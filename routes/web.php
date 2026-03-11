<?php

use App\Domains\Auth\Controllers\ForgotPasswordController;
use App\Domains\Auth\Controllers\LoginController;
use App\Domains\Auth\Controllers\LogoutController;
use App\Domains\Auth\Controllers\RegisterController;
use App\Domains\Auth\Controllers\ResetPasswordController;
use App\Domains\Auth\Controllers\VerificationController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TrackController as AdminTrackController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\SuperAdmin\LogController;
use App\Http\Controllers\SuperAdmin\SystemController;
use App\Http\Controllers\SuperAdmin\BackupController;
use App\Http\Controllers\SuperAdmin\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// GUEST ROUTES (Belum Login)
// ============================================
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ============================================
// AUTH ROUTES (Sudah Login)
// ============================================
Route::middleware('auth')->group(function () {

    // Logout - Change to DELETE method for better security
    Route::delete('/logout', [LogoutController::class, 'logout'])->name('logout');

    // ========================================
    // PROFILE MANAGEMENT
    // ========================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::get('/password', [ProfileController::class, 'password'])->name('password');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    });

    // ========================================
    // EMAIL VERIFICATION
    // ========================================
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'send'])->name('verification.send');

    // ============================================
    // STUDENT ROUTES
    // ============================================
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        // Track selection (harus sebelum middleware track.selected)
        Route::get('/track/select', [TrackController::class, 'select'])->name('track.select');
        Route::post('/track/select', [TrackController::class, 'store'])->name('track.store');

        // Protected routes (wajib sudah pilih track)
        Route::middleware('track.selected')->group(function () {
            Route::get('/dashboard', function () {
                return view('student.dashboard');
            })->name('dashboard');

            // Tambahkan route student lainnya di sini
            Route::get('/courses', function () {
                return view('student.courses');
            })->name('courses');

            Route::get('/certificates', function () {
                return view('student.certificates');
            })->name('certificates');
        });
    });

    // Alternative track selection route (untuk redirect)
    Route::middleware(['role:student'])->get('/select-track', [TrackController::class, 'select'])->name('track.select');

    // ============================================
    // INSTRUCTOR ROUTES
    // ============================================
    Route::middleware('role:instructor')->prefix('instructor')->name('instructor.')->group(function () {
        Route::get('/dashboard', function () {
            return view('instructor.dashboard');
        })->name('dashboard');

        Route::get('/courses', function () {
            return view('instructor.courses');
        })->name('courses');

        Route::get('/students', function () {
            return view('instructor.students');
        })->name('students');
    });

    // ============================================
    // ADMIN ROUTES (Admin & Super Admin)
    // ============================================
    Route::middleware('role:admin,super-admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // ========================================
        // USER MANAGEMENT
        // ========================================
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/impersonate', [UserController::class, 'impersonate'])->name('impersonate');
            Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
        });

        // ========================================
        // ROLE MANAGEMENT
        // ========================================
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::get('/create', [RoleController::class, 'create'])->name('create');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
            Route::post('/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('permissions');
        });

        // ========================================
        // TRACK MANAGEMENT
        // ========================================
        Route::prefix('tracks')->name('tracks.')->group(function () {
            Route::get('/', [AdminTrackController::class, 'index'])->name('index');
            Route::get('/create', [AdminTrackController::class, 'create'])->name('create');
            Route::post('/', [AdminTrackController::class, 'store'])->name('store');
            Route::get('/{track}/edit', [AdminTrackController::class, 'edit'])->name('edit');
            Route::put('/{track}', [AdminTrackController::class, 'update'])->name('update');
            Route::delete('/{track}', [AdminTrackController::class, 'destroy'])->name('destroy');
        });

        // ========================================
        // DASHBOARD STATISTICS (AJAX)
        // ========================================
        Route::prefix('stats')->name('stats.')->group(function () {
            Route::get('/users', [StatsController::class, 'users'])->name('users');
            Route::get('/courses', [StatsController::class, 'courses'])->name('courses');
        });
    });

    // ============================================
    // SUPER ADMIN ONLY ROUTES
    // ============================================
    Route::middleware('role:super-admin')->prefix('super-admin')->name('super-admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', function () {
            return view('super-admin.dashboard.index');
        })->name('dashboard');

        // System Logs
        Route::prefix('logs')->name('logs.')->group(function () {
            Route::get('/', [LogController::class, 'index'])->name('index');
            Route::get('/export', [LogController::class, 'export'])->name('export');
            Route::get('/{log}', [LogController::class, 'show'])->name('show');
            Route::delete('/{log}', [LogController::class, 'destroy'])->name('destroy');
            Route::post('/clear-old', [LogController::class, 'clearOld'])->name('clear-old');
        });

        // System Information & Maintenance
        Route::prefix('system')->name('system.')->group(function () {
            Route::get('/', [SystemController::class, 'index'])->name('index');
            Route::get('/info', [SystemController::class, 'info'])->name('info');
            Route::post('/cache-clear', [SystemController::class, 'clearCache'])->name('cache-clear');
            Route::post('/optimize', [SystemController::class, 'optimize'])->name('optimize');
            Route::post('/maintenance', [SystemController::class, 'maintenance'])->name('maintenance');
        });

        // Backup Management
        Route::prefix('backups')->name('backups.')->group(function () {
            Route::get('/', [BackupController::class, 'index'])->name('index');
            Route::post('/create', [BackupController::class, 'create'])->name('create');
            Route::get('/{backup}/download', [BackupController::class, 'download'])->name('download');
            Route::post('/{backup}/restore', [BackupController::class, 'restore'])->name('restore');
            Route::delete('/{backup}', [BackupController::class, 'destroy'])->name('destroy');
        });

        // System Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::put('/', [SettingsController::class, 'update'])->name('update');
        });
    });
});

// ============================================
// PUBLIC ROUTES
// ============================================
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

// ============================================
// TEST ROUTES (Hanya untuk development)
// ============================================
if (app()->environment('local')) {
    Route::get('/test/email', function () {
        return view('emails.welcome', ['userName' => 'Test User', 'trackName' => 'Web Developer', 'dashboardUrl' => '#']);
    });

    Route::get('/test/verification-email', function () {
        return view('emails.verification', ['userName' => 'Test User', 'verificationUrl' => '#']);
    });
}
