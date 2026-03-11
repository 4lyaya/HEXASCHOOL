<?php
// app/Http/Controllers/SuperAdmin/LogController.php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;

class LogController extends Controller
{
    /**
     * Display a listing of system logs.
     */
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by model
        if ($request->filled('model_type')) {
            $query->where('model_type', 'like', '%' . $request->model_type . '%');
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Get paginated results
        $logs = $query->paginate(50);

        // Append query parameters to pagination links (alternative to withQueryString)
        $logs->appends($request->query());

        // Get unique actions for filter dropdown
        $actions = ActivityLog::distinct()->pluck('action');

        // Get users who have logs
        $users = ActivityLog::with('user')
            ->select('user_id')
            ->distinct()
            ->get()
            ->pluck('user')
            ->filter();

        $stats = [
            'total' => ActivityLog::count(),
            'today' => ActivityLog::whereDate('created_at', today())->count(),
            'this_week' => ActivityLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => ActivityLog::whereMonth('created_at', now()->month)->count(),
        ];

        return view('super-admin.logs.index', compact('logs', 'actions', 'users', 'stats'));
    }

    /**
     * Display the specified log.
     */
    public function show($id): View
    {
        $log = ActivityLog::with('user')->findOrFail($id);

        // Parse JSON data for display
        $oldValues = $log->old_values ? json_encode(json_decode($log->old_values), JSON_PRETTY_PRINT) : null;
        $newValues = $log->new_values ? json_encode(json_decode($log->new_values), JSON_PRETTY_PRINT) : null;

        return view('super-admin.logs.show', compact('log', 'oldValues', 'newValues'));
    }

    /**
     * Remove the specified log.
     */
    public function destroy($id): RedirectResponse
    {
        $log = ActivityLog::findOrFail($id);
        $log->delete();

        return redirect()->route('super-admin.logs.index')
            ->with('success', 'Log berhasil dihapus.');
    }

    /**
     * Clear all logs older than specified days.
     */
    public function clearOld(Request $request): RedirectResponse
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $cutoffDate = now()->subDays($request->days);
        $count = ActivityLog::where('created_at', '<', $cutoffDate)->delete();

        return redirect()->route('super-admin.logs.index')
            ->with('success', "{$count} log yang lebih dari {$request->days} hari berhasil dihapus.");
    }

    /**
     * Export logs to CSV.
     */
    public function export(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->get();

        $filename = 'logs-export-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($logs) {
            $handle = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($handle, [
                'ID',
                'User',
                'Action',
                'Model Type',
                'Model ID',
                'IP Address',
                'User Agent',
                'URL',
                'Method',
                'Created At'
            ]);

            // Add data rows
            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->user ? $log->user->name . ' (' . $log->user->email . ')' : 'System',
                    $log->action,
                    $log->model_type,
                    $log->model_id,
                    $log->ip_address,
                    $log->user_agent,
                    $log->url,
                    $log->method,
                    $log->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
