<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Web Developer, Mobile Developer, Game Developer
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('icon')->nullable(); // FontAwesome class
            $table->string('color')->default('#3B82F6'); // Hex color
            $table->string('thumbnail')->nullable(); // Gambar track
            $table->integer('order')->default(0); // Urutan tampil
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
