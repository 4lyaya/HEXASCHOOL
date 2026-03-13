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
    // STUDENT ROUTES (Update bagian student)
    // ============================================
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        // Track selection
        Route::get('/track/select', [TrackController::class, 'select'])->name('track.select');
        Route::post('/track/select', [TrackController::class, 'store'])->name('track.store');

        // Protected routes
        Route::middleware('track.selected')->group(function () {
            // Dashboard
            Route::get('/dashboard', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');

            // Courses
            Route::get('/courses', [App\Http\Controllers\Student\CourseController::class, 'index'])->name('courses.index');
            Route::get('/courses/my-courses', [App\Http\Controllers\Student\CourseController::class, 'myCourses'])->name('courses.my');
            Route::get('/courses/{course:slug}', [App\Http\Controllers\Student\CourseController::class, 'show'])->name('courses.show');
            Route::post('/courses/{course}/enroll', [App\Http\Controllers\Student\CourseController::class, 'enroll'])->name('courses.enroll');

            // Lessons
            Route::get('/courses/{course}/lessons/{lesson}', [App\Http\Controllers\Student\LessonController::class, 'show'])->name('lessons.show');
            Route::post('/courses/{course}/lessons/{lesson}/complete', [App\Http\Controllers\Student\LessonController::class, 'complete'])->name('lessons.complete');

            // Quizzes
            Route::get('/courses/{course}/lessons/{lesson}/quiz', [App\Http\Controllers\Student\QuizController::class, 'show'])->name('quizzes.show');
            Route::get('/courses/{course}/lessons/{lesson}/quiz/start', [App\Http\Controllers\Student\QuizController::class, 'start'])->name('quizzes.start');
            Route::post('/courses/{course}/lessons/{lesson}/quiz/{attempt}/submit', [App\Http\Controllers\Student\QuizController::class, 'submit'])->name('quizzes.submit');
            Route::get('/courses/{course}/lessons/{lesson}/quiz/{attempt}/result', [App\Http\Controllers\Student\QuizController::class, 'result'])->name('quizzes.result');

            // Certificates
            Route::get('/certificates', [App\Http\Controllers\Student\CertificateController::class, 'index'])->name('certificates.index');
            Route::get('/certificates/{certificate}', [App\Http\Controllers\Student\CertificateController::class, 'show'])->name('certificates.show');
            Route::get('/certificates/{certificate}/download', [App\Http\Controllers\Student\CertificateController::class, 'download'])->name('certificates.download');
            Route::get('/certificates/verify', [App\Http\Controllers\Student\CertificateController::class, 'verify'])->name('certificates.verify');

            // Discussions
            Route::get('/courses/{course}/discussions', [App\Http\Controllers\Student\DiscussionController::class, 'index'])->name('discussions.index');
            Route::get('/courses/{course}/discussions/create', [App\Http\Controllers\Student\DiscussionController::class, 'create'])->name('discussions.create');
            Route::post('/courses/{course}/discussions', [App\Http\Controllers\Student\DiscussionController::class, 'store'])->name('discussions.store');
            Route::get('/courses/{course}/discussions/{discussion}', [App\Http\Controllers\Student\DiscussionController::class, 'show'])->name('discussions.show');
            Route::post('/courses/{course}/discussions/{discussion}/reply', [App\Http\Controllers\Student\DiscussionController::class, 'reply'])->name('discussions.reply');
            Route::post('/courses/{course}/discussions/{discussion}/vote', [App\Http\Controllers\Student\DiscussionController::class, 'vote'])->name('discussions.vote');
        });
    });

    // ============================================
    // INSTRUCTOR ROUTES (Update dengan fitur baru)
    // ============================================
    Route::middleware('role:instructor')->prefix('instructor')->name('instructor.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Instructor\AnalyticsController::class, 'index'])->name('dashboard');

        // Course Management
        Route::get('/courses', [App\Http\Controllers\Instructor\ManageCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [App\Http\Controllers\Instructor\ManageCourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [App\Http\Controllers\Instructor\ManageCourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}', [App\Http\Controllers\Instructor\ManageCourseController::class, 'manage'])->name('courses.manage');
        Route::get('/courses/{course}/edit', [App\Http\Controllers\Instructor\ManageCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [App\Http\Controllers\Instructor\ManageCourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [App\Http\Controllers\Instructor\ManageCourseController::class, 'destroy'])->name('courses.destroy');
        Route::post('/courses/{course}/publish', [App\Http\Controllers\Instructor\ManageCourseController::class, 'publish'])->name('courses.publish');
        Route::post('/courses/{course}/unpublish', [App\Http\Controllers\Instructor\ManageCourseController::class, 'unpublish'])->name('courses.unpublish');

        // Section Management
        Route::post('/courses/{course}/sections', [App\Http\Controllers\Instructor\ManageSectionController::class, 'store'])->name('sections.store');
        Route::put('/courses/{course}/sections/{section}', [App\Http\Controllers\Instructor\ManageSectionController::class, 'update'])->name('sections.update');
        Route::delete('/courses/{course}/sections/{section}', [App\Http\Controllers\Instructor\ManageSectionController::class, 'destroy'])->name('sections.destroy');
        Route::post('/courses/{course}/sections/reorder', [App\Http\Controllers\Instructor\ManageSectionController::class, 'reorder'])->name('sections.reorder');

        // Lesson Management
        Route::get('/courses/{course}/lessons/create', [App\Http\Controllers\Instructor\ManageLessonController::class, 'create'])->name('lessons.create');
        Route::post('/courses/{course}/lessons', [App\Http\Controllers\Instructor\ManageLessonController::class, 'store'])->name('lessons.store');
        Route::get('/courses/{course}/lessons/{lesson}/edit', [App\Http\Controllers\Instructor\ManageLessonController::class, 'edit'])->name('lessons.edit');
        Route::put('/courses/{course}/lessons/{lesson}', [App\Http\Controllers\Instructor\ManageLessonController::class, 'update'])->name('lessons.update');
        Route::delete('/courses/{course}/lessons/{lesson}', [App\Http\Controllers\Instructor\ManageLessonController::class, 'destroy'])->name('lessons.destroy');
        Route::post('/courses/{course}/lessons/reorder', [App\Http\Controllers\Instructor\ManageLessonController::class, 'reorder'])->name('lessons.reorder');
        Route::post('/courses/{course}/lessons/{lesson}/move', [App\Http\Controllers\Instructor\ManageLessonController::class, 'move'])->name('lessons.move');

        // Quiz Management
        Route::get('/courses/{course}/lessons/{lesson}/quiz', [App\Http\Controllers\Instructor\ManageQuizController::class, 'index'])->name('quizzes.index');
        Route::get('/courses/{course}/lessons/{lesson}/quiz/create', [App\Http\Controllers\Instructor\ManageQuizController::class, 'create'])->name('quizzes.create');
        Route::post('/courses/{course}/lessons/{lesson}/quiz', [App\Http\Controllers\Instructor\ManageQuizController::class, 'store'])->name('quizzes.store');
        Route::get('/courses/{course}/lessons/{lesson}/quiz/{quiz}/edit', [App\Http\Controllers\Instructor\ManageQuizController::class, 'edit'])->name('quizzes.edit');
        Route::put('/courses/{course}/lessons/{lesson}/quiz/{quiz}', [App\Http\Controllers\Instructor\ManageQuizController::class, 'update'])->name('quizzes.update');
        Route::delete('/courses/{course}/lessons/{lesson}/quiz/{quiz}', [App\Http\Controllers\Instructor\ManageQuizController::class, 'destroy'])->name('quizzes.destroy');
        Route::get('/courses/{course}/lessons/{lesson}/quiz/{quiz}/results', [App\Http\Controllers\Instructor\ManageQuizController::class, 'results'])->name('quizzes.results');

        // Student Progress
        Route::get('/students', [App\Http\Controllers\Instructor\StudentProgressController::class, 'index'])->name('students.index');
        Route::get('/students/{student}', [App\Http\Controllers\Instructor\StudentProgressController::class, 'show'])->name('students.show');
        Route::get('/students/{student}/course/{course}', [App\Http\Controllers\Instructor\StudentProgressController::class, 'courseProgress'])->name('students.course');

        // Analytics
        Route::get('/analytics/course/{course}', [App\Http\Controllers\Instructor\AnalyticsController::class, 'course'])->name('analytics.course');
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
