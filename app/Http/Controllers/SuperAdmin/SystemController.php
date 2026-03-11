<?php
// app/Http/Controllers/SuperAdmin/SystemController.php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class SystemController extends Controller
{
    /**
     * Display system information.
     */
    public function index(): View
    {
        $systemInfo = [
            'laravel_version' => app()->version(),
            'php_version' => phpversion(),
            'environment' => app()->environment(),
            'debug_mode' => config('app.debug'),
            'url' => config('app.url'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ];

        $serverInfo = [
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'server_name' => $_SERVER['SERVER_NAME'] ?? 'Unknown',
            'server_port' => $_SERVER['SERVER_PORT'] ?? 'Unknown',
            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
            'database_connection' => config('database.default'),
            'database_name' => config('database.connections.mysql.database'),
        ];

        $extensions = get_loaded_extensions();
        $requiredExtensions = ['openssl', 'pdo', 'mbstring', 'tokenizer', 'xml', 'curl', 'json'];

        $extensionsStatus = [];
        foreach ($requiredExtensions as $ext) {
            $extensionsStatus[$ext] = extension_loaded($ext);
        }

        $storageLink = File::exists(public_path('storage'));
        $writablePaths = [
            storage_path() => is_writable(storage_path()),
            storage_path('logs') => is_writable(storage_path('logs')),
            storage_path('framework/cache') => is_writable(storage_path('framework/cache')),
            storage_path('framework/sessions') => is_writable(storage_path('framework/sessions')),
            storage_path('framework/views') => is_writable(storage_path('framework/views')),
            base_path('bootstrap/cache') => is_writable(base_path('bootstrap/cache')),
        ];

        return view('super-admin.system.index', compact(
            'systemInfo',
            'serverInfo',
            'extensions',
            'extensionsStatus',
            'storageLink',
            'writablePaths'
        ));
    }

    /**
     * Get detailed system information (AJAX).
     */
    public function info(): JsonResponse
    {
        $composer = json_decode(File::get(base_path('composer.json')), true);

        // Get database size
        $databaseSize = 0;
        try {
            $dbName = config('database.connections.mysql.database');
            $result = DB::select("
                SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size'
                FROM information_schema.tables
                WHERE table_schema = ?
                GROUP BY table_schema
            ", [$dbName]);

            $databaseSize = $result[0]->size ?? 0;
        } catch (\Exception $e) {
            Log::error('Failed to get database size: ' . $e->getMessage());
        }

        // Get cache info
        $cacheInfo = [
            'config' => Cache::get('config_cache_status', 'unknown'),
            'routes' => app()->routesAreCached() ? 'cached' : 'not cached',
            'events' => app()->eventsAreCached() ? 'cached' : 'not cached',
        ];

        // Get queue info
        $failedJobs = DB::table('failed_jobs')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'composer_packages' => $composer['require'] ?? [],
                'dev_packages' => $composer['require-dev'] ?? [],
                'database_size' => $databaseSize . ' MB',
                'cache_info' => $cacheInfo,
                'failed_jobs' => $failedJobs,
                'memory_usage' => $this->formatBytes(memory_get_usage(true)),
                'peak_memory' => $this->formatBytes(memory_get_peak_usage(true)),
                'disk_free' => $this->formatBytes(disk_free_space(base_path())),
                'disk_total' => $this->formatBytes(disk_total_space(base_path())),
            ]
        ]);
    }

    /**
     * Clear various caches.
     */
    public function clearCache(Request $request): RedirectResponse
    {
        $type = $request->input('type', 'all');

        try {
            switch ($type) {
                case 'config':
                    Artisan::call('config:clear');
                    $message = 'Configuration cache cleared.';
                    break;
                case 'route':
                    Artisan::call('route:clear');
                    $message = 'Route cache cleared.';
                    break;
                case 'view':
                    Artisan::call('view:clear');
                    $message = 'View cache cleared.';
                    break;
                case 'cache':
                    Artisan::call('cache:clear');
                    $message = 'Application cache cleared.';
                    break;
                case 'all':
                default:
                    Artisan::call('optimize:clear');
                    $message = 'All caches cleared.';
                    break;
            }

            Log::info('Cache cleared by super admin', ['type' => $type, 'user_id' => auth()->id()]);

            return redirect()->route('super-admin.system')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('super-admin.system')
                ->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    /**
     * Toggle maintenance mode.
     */
    public function maintenance(Request $request): RedirectResponse
    {
        $request->validate([
            'secret' => 'nullable|string|max:50',
            'message' => 'nullable|string|max:255',
            'allowed_ips' => 'nullable|string',
        ]);

        try {
            if (app()->isDownForMaintenance()) {
                // Bring application up
                Artisan::call('up');
                $message = 'Maintenance mode disabled.';
            } else {
                // Put application down
                $params = [];

                if ($request->filled('secret')) {
                    $params['secret'] = $request->secret;
                }

                if ($request->filled('message')) {
                    $params['message'] = $request->message;
                }

                if ($request->filled('allowed_ips')) {
                    $ips = array_map('trim', explode(',', $request->allowed_ips));
                    $params['allow'] = $ips;
                }

                Artisan::call('down', $params);
                $message = 'Maintenance mode enabled.';
            }

            Log::info('Maintenance mode toggled', [
                'new_state' => app()->isDownForMaintenance() ? 'down' : 'up',
                'user_id' => auth()->id()
            ]);

            return redirect()->route('super-admin.system')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('super-admin.system')
                ->with('error', 'Failed to toggle maintenance mode: ' . $e->getMessage());
        }
    }

    /**
     * Optimize application.
     */
    public function optimize(): RedirectResponse
    {
        try {
            Artisan::call('optimize');

            Log::info('Application optimized by super admin', ['user_id' => auth()->id()]);

            return redirect()->route('super-admin.system')
                ->with('success', 'Application optimized successfully.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.system')
                ->with('error', 'Failed to optimize: ' . $e->getMessage());
        }
    }

    /**
     * Format bytes to human readable format.
     */
    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
