<?php
// database/migrations/2026_03_13_000002_create_notification_preferences_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('email_notifications')->default(true);
            $table->boolean('push_notifications')->default(true);
            $table->boolean('sms_notifications')->default(false);
            $table->boolean('course_updates')->default(true);
            $table->boolean('discussion_replies')->default(true);
            $table->boolean('new_courses')->default(true);
            $table->boolean('promotions')->default(false);
            $table->boolean('reminders')->default(true);
            $table->enum('digest_frequency', ['hourly', 'daily', 'weekly', 'monthly'])->default('daily');
            $table->time('quiet_hours_start')->nullable();
            $table->time('quiet_hours_end')->nullable();
            $table->string('timezone')->default('UTC');
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
