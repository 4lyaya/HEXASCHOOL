<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->foreignId('enrollment_id')->constrained('enrollments')->onDelete('cascade');
            $table->enum('status', ['not_started', 'in_progress', 'almost_completed', 'completed'])->default('not_started');
            $table->integer('progress_percentage')->default(0);
            $table->integer('last_position_seconds')->default(0);
            $table->integer('video_current_time')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->integer('quiz_attempts')->default(0);
            $table->decimal('quiz_score', 5, 2)->nullable();
            $table->boolean('quiz_passed')->default(false);
            $table->json('notes')->nullable();
            $table->timestamps();

            // Unique per user per lesson
            $table->unique(['user_id', 'lesson_id'], 'unique_user_lesson_progress');

            // Indexes
            $table->index('user_id');
            $table->index('course_id');
            $table->index('lesson_id');
            $table->index('enrollment_id');
            $table->index('status');
            $table->index('completed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
    }
};
