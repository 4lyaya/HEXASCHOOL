<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign dulu kalau ada
            if (Schema::hasColumn('users', 'track_id')) {
                $table->dropForeign(['track_id']);
                $table->dropColumn('track_id');
                $table->dropColumn('track_selected_at');
            }

            // Buat ulang dengan onDelete yang benar
            $table->foreignId('track_id')
                ->nullable()
                ->after('id')
                ->constrained('tracks')
                ->nullOnDelete(); // Kalau track dihapus, user tetap ada

            $table->timestamp('track_selected_at')
                ->nullable()
                ->after('track_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['track_id']);
            $table->dropColumn(['track_id', 'track_selected_at']);
        });
    }
};
