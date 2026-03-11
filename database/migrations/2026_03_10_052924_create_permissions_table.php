<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // View Users, Create Course, etc
            $table->string('slug')->unique(); // users.view, courses.create
            $table->text('description')->nullable();
            $table->string('module'); // users, courses, roles, reports, etc
            $table->string('group')->nullable(); // User Management, Content Management
            $table->integer('sort_order')->default(0); // Untur urutan di checkbox
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
