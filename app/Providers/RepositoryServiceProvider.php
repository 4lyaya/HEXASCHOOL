<?php

namespace App\Providers;

use App\Domains\Auth\Repositories\AuthRepository;
use App\Domains\Auth\Repositories\Contracts\AuthRepositoryInterface;

use App\Domains\Course\Repositories\CertificateRepository;
use App\Domains\Course\Repositories\CourseRepository;
use App\Domains\Course\Repositories\EnrollmentRepository;
use App\Domains\Course\Repositories\LessonRepository;
use App\Domains\Course\Repositories\LessonProgressRepository;
use App\Domains\Course\Repositories\QuizRepository;
use App\Domains\Course\Repositories\QuizAttemptRepository;
use App\Domains\Course\Repositories\Contracts\CertificateRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\CourseRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\LessonRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\LessonProgressRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\QuizRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\QuizAttemptRepositoryInterface;

use App\Domains\Discussion\Repositories\DiscussionRepository;
use App\Domains\Discussion\Repositories\Contracts\DiscussionRepositoryInterface;

use App\Domains\Role\Repositories\PermissionRepository;
use App\Domains\Role\Repositories\RoleRepository;
use App\Domains\Role\Repositories\Contracts\PermissionRepositoryInterface;
use App\Domains\Role\Repositories\Contracts\RoleRepositoryInterface;

use App\Domains\Track\Repositories\TrackRepository;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;

use App\Domains\User\Repositories\UserRepository;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        // Auth
        AuthRepositoryInterface::class => AuthRepository::class,

        // Course
        CertificateRepositoryInterface::class => CertificateRepository::class,
        CourseRepositoryInterface::class => CourseRepository::class,
        EnrollmentRepositoryInterface::class => EnrollmentRepository::class,
        LessonRepositoryInterface::class => LessonRepository::class,
        LessonProgressRepositoryInterface::class => LessonProgressRepository::class, // Baru
        QuizRepositoryInterface::class => QuizRepository::class, // Baru
        QuizAttemptRepositoryInterface::class => QuizAttemptRepository::class, // Baru

        // Discussion
        DiscussionRepositoryInterface::class => DiscussionRepository::class,

        // Role
        RoleRepositoryInterface::class => RoleRepository::class,
        PermissionRepositoryInterface::class => PermissionRepository::class,

        // Track
        TrackRepositoryInterface::class => TrackRepository::class,

        // User
        UserRepositoryInterface::class => UserRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
