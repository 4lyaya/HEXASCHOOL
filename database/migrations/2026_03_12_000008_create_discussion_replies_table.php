<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discussion_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discussion_id')->constrained('discussions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('content');
            $table->boolean('is_solution')->default(false);
            $table->boolean('is_edited')->default(false);
            $table->timestamp('edited_at')->nullable();
            $table->integer('likes_count')->default(0);
            $table->json('mentions')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('discussion_id');
            $table->index('user_id');
            $table->index('is_solution');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discussion_replies');
    }
};
