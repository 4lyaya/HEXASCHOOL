<?php

namespace App\Providers;

use App\Domains\Auth\Events\Handlers\SendWelcomeNotification;
use App\Domains\Auth\Events\PasswordResetRequested;
use App\Domains\Auth\Events\UserRegistered;

use App\Domains\Course\Events\EnrollmentCreated;
use App\Domains\Course\Events\CourseCompleted;
use App\Domains\Course\Events\LessonCompleted;
use App\Domains\Course\Events\CertificateGenerated;
use App\Domains\Course\Events\Handlers\SendEnrollmentConfirmation;
use App\Domains\Course\Events\Handlers\NotifyInstructorOnEnrollment;
use App\Domains\Course\Events\Handlers\UpdateCourseRating;
use App\Domains\Course\Events\Handlers\GenerateCertificate;
use App\Domains\Course\Events\Handlers\SendCompletionNotification;
use App\Domains\Course\Events\Handlers\UpdateProgressStats;

use App\Domains\Discussion\Events\NewDiscussionPosted;
use App\Domains\Discussion\Events\NewReplyPosted;
use App\Domains\Discussion\Listeners\NotifyCourseParticipants;
use App\Domains\Discussion\Listeners\SendMentionNotifications;
use App\Domains\Discussion\Listeners\NotifyDiscussionParticipants;

use App\Domains\User\Events\UserProfileUpdated;
use App\Domains\User\Events\UserDeleted;
use App\Domains\User\Events\UserRoleChanged;
use App\Domains\User\Events\Handlers\SendProfileUpdateNotification;
use App\Domains\User\Events\Handlers\CleanupUserData;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        // Bawaan Laravel
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        // Auth Domain
        UserRegistered::class => [
            SendWelcomeNotification::class,
        ],
        PasswordResetRequested::class => [],

        // Course Domain
        EnrollmentCreated::class => [
            SendEnrollmentConfirmation::class,
            NotifyInstructorOnEnrollment::class,
            UpdateProgressStats::class . '@onEnrollmentCreated',
        ],
        CourseCompleted::class => [
            GenerateCertificate::class,
            SendCompletionNotification::class,
            UpdateCourseRating::class,
            UpdateProgressStats::class . '@onCourseCompleted',
        ],
        LessonCompleted::class => [
            UpdateProgressStats::class . '@onLessonCompleted',
        ],
        CertificateGenerated::class => [],

        // Discussion Domain
        NewDiscussionPosted::class => [
            NotifyCourseParticipants::class,
            SendMentionNotifications::class,
        ],
        NewReplyPosted::class => [
            NotifyDiscussionParticipants::class,
            SendMentionNotifications::class,
        ],

        // User Domain
        UserProfileUpdated::class => [
            SendProfileUpdateNotification::class,
        ],
        UserDeleted::class => [
            CleanupUserData::class,
        ],
        UserRoleChanged::class => [],
    ];

    protected $subscribe = [
        UpdateProgressStats::class,
    ];

    public function boot(): void
    {
        parent::boot();
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
