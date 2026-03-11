<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->enum('status', ['active', 'completed', 'expired', 'cancelled'])->default('active');
            $table->enum('payment_status', ['pending', 'paid', 'free', 'refunded'])->default('free');
            $table->timestamp('enrolled_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->integer('progress_percentage')->default(0);
            $table->integer('completed_lessons')->default(0);
            $table->integer('total_lessons')->default(0);
            $table->timestamp('last_accessed_at')->nullable();
            $table->json('completed_lesson_ids')->nullable();
            $table->json('quiz_scores')->nullable();
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->boolean('certificate_issued')->default(false);
            $table->timestamp('certificate_issued_at')->nullable();
            $table->string('certificate_number')->nullable()->unique();
            $table->timestamps();

            // Unique enrollment per user per course
            $table->unique(['user_id', 'course_id']);

            // Indexes
            $table->index('user_id');
            $table->index('course_id');
            $table->index('status');
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
