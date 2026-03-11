<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Super Admin, Admin, Instructor, Student
            $table->string('slug')->unique(); // super-admin, admin, instructor, student
            $table->text('description')->nullable();
            $table->string('color')->default('#6B7280'); // Untuk UI badge
            $table->integer('level')->default(0); // 999 = Super Admin, 100 = Admin, 50 = Instructor, 10 = Student
            $table->boolean('is_deletable')->default(true); // Super Admin gak bisa dihapus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
