<?php
// database/migrations/2026_03_13_000001_create_discussion_votes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discussion_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('discussion_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('reply_id')->nullable()->constrained('discussion_replies')->onDelete('cascade');
            $table->enum('vote_type', ['up', 'down'])->default('up');
            $table->timestamps();

            // User hanya bisa vote sekali per diskusi/reply
            $table->unique(['user_id', 'discussion_id'], 'user_discussion_vote_unique');
            $table->unique(['user_id', 'reply_id'], 'user_reply_vote_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discussion_votes');
    }
};
