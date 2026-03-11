<?php
// app/Http/Controllers/Admin/StatsController.php

namespace App\Http\Controllers\Admin;

use App\Domains\Role\Models\Role;
use App\Domains\Track\Models\Track;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatsController extends Controller
{
    /**
     * Get user statistics for dashboard
     */
    public function users(Request $request): View
    {
        // Statistik dasar users
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $unverifiedUsers = User::whereNull('email_verified_at')->count();

        // User registration trend (7 hari terakhir)
        $userTrend = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('d M'),
                    'count' => $item->count
                ];
            });

        // Users by role
        $usersByRole = Role::withCount('users')
            ->get()
            ->map(function ($role) {
                return [
                    'role' => $role->name,
                    'color' => $role->color,
                    'count' => $role->users_count
                ];
            });

        // Users by track
        $usersByTrack = Track::withCount('users')
            ->get()
            ->map(function ($track) {
                return [
                    'track' => $track->name,
                    'color' => $track->color,
                    'count' => $track->users_count
                ];
            });

        // Users by gender
        $usersByGender = [
            'male' => User::where('gender', 'male')->count(),
            'female' => User::where('gender', 'female')->count(),
            'other' => User::where('gender', 'other')->count(),
            'unspecified' => User::whereNull('gender')->count(),
        ];

        // Recent users (10 terbaru)
        $recentUsers = User::with(['roles', 'track'])
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                    'role' => $user->roles->first()?->name ?? 'No Role',
                    'role_color' => $user->roles->first()?->color ?? '#6B7280',
                    'track' => $user->track?->name,
                    'track_color' => $user->track?->color,
                    'created_at' => $user->created_at->diffForHumans(),
                    'is_active' => $user->is_active,
                    'is_verified' => !is_null($user->email_verified_at),
                ];
            });

        // User activity (last 30 days login)
        $activeUsersLast30Days = User::where('last_login_at', '>=', Carbon::now()->subDays(30))
            ->count();

        $activeUsersToday = User::whereDate('last_login_at', Carbon::today())
            ->count();

        // Top users by activity
        $mostActiveUsers = User::whereNotNull('last_login_at')
            ->orderBy('last_login_at', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'email', 'last_login_at', 'avatar'])
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                    'last_active' => $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never',
                ];
            });

        return view('admin.stats.users', compact(
            'totalUsers',
            'activeUsers',
            'verifiedUsers',
            'unverifiedUsers',
            'userTrend',
            'usersByRole',
            'usersByTrack',
            'usersByGender',
            'recentUsers',
            'activeUsersLast30Days',
            'activeUsersToday',
            'mostActiveUsers'
        ));
    }

    /**
     * Get course statistics for dashboard
     * Note: Ini adalah placeholder karena struktur Course belum dibuat
     * Silakan sesuaikan ketika model Course sudah tersedia
     */
    public function courses(Request $request): View
    {
        // Placeholder data - akan diganti dengan query real ketika model Course tersedia
        $totalCourses = 0;
        $publishedCourses = 0;
        $draftCourses = 0;
        $archivedCourses = 0;

        $totalLessons = 0;
        $totalEnrollments = 0;
        $completedEnrollments = 0;

        // Course categories/levels
        $coursesByLevel = [
            ['level' => 'Pemula', 'count' => 0, 'color' => '#10B981'],
            ['level' => 'Menengah', 'count' => 0, 'color' => '#F59E0B'],
            ['level' => 'Lanjutan', 'count' => 0, 'color' => '#EF4444'],
        ];

        // Courses by track
        $coursesByTrack = Track::withCount(['courses' => function ($query) {
            // Ini akan jalan ketika relasi courses sudah ada di model Track
        }])->get()->map(function ($track) {
            return [
                'track' => $track->name,
                'color' => $track->color,
                'count' => $track->courses_count ?? 0
            ];
        });

        // Popular courses (by enrollment)
        $popularCourses = []; // Isi dengan query real

        // Recent courses
        $recentCourses = []; // Isi dengan query real

        // Instructor stats
        $totalInstructors = User::whereHas('roles', function ($query) {
            $query->where('slug', 'instructor');
        })->count();

        $activeInstructors = User::whereHas('roles', function ($query) {
            $query->where('slug', 'instructor');
        })
            ->where('last_login_at', '>=', Carbon::now()->subDays(30))
            ->count();

        // Enrollment trend (last 30 days)
        $enrollmentTrend = []; // Isi dengan query real

        // Completion rate
        $completionRate = 0; // Hitung dari data real

        return view('admin.stats.courses', compact(
            'totalCourses',
            'publishedCourses',
            'draftCourses',
            'archivedCourses',
            'totalLessons',
            'totalEnrollments',
            'completedEnrollments',
            'coursesByLevel',
            'coursesByTrack',
            'popularCourses',
            'recentCourses',
            'totalInstructors',
            'activeInstructors',
            'enrollmentTrend',
            'completionRate'
        ));
    }

    /**
     * Get dashboard overview stats
     */
    public function overview(Request $request): View
    {
        // Quick stats untuk dashboard utama
        $quickStats = [
            'users' => [
                'total' => User::count(),
                'today' => User::whereDate('created_at', Carbon::today())->count(),
                'active' => User::where('last_login_at', '>=', Carbon::now()->subDays(7))->count(),
            ],
            'courses' => [
                'total' => 0, // Ganti dengan query real
                'published' => 0,
                'enrollments' => 0,
            ],
            'instructors' => [
                'total' => User::whereHas('roles', function ($q) {
                    $q->where('slug', 'instructor');
                })->count(),
                'active' => User::whereHas('roles', function ($q) {
                    $q->where('slug', 'instructor');
                })->where('last_login_at', '>=', Carbon::now()->subDays(7))->count(),
            ],
            'students' => [
                'total' => User::whereHas('roles', function ($q) {
                    $q->where('slug', 'student');
                })->count(),
                'active' => User::whereHas('roles', function ($q) {
                    $q->where('slug', 'student');
                })->where('last_login_at', '>=', Carbon::now()->subDays(7))->count(),
            ],
        ];

        return view('admin.dashboard', compact('quickStats'));
    }

    /**
     * Export user statistics as JSON (for API/Charts)
     */
    public function exportUserStats(Request $request)
    {
        $type = $request->get('type', 'overview');

        $data = match ($type) {
            'roles' => Role::withCount('users')->get(),
            'tracks' => Track::withCount('users')->get(),
            'trend' => User::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            default => [
                'total' => User::count(),
                'active' => User::where('is_active', true)->count(),
                'verified' => User::whereNotNull('email_verified_at')->count(),
                'last_7_days' => User::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
            ]
        };

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
