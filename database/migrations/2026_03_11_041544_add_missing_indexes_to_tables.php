<?php
// database/migrations/2026_03_11_040500_add_missing_indexes_to_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hanya tambah index yang belum ada di sessions
        Schema::table('sessions', function (Blueprint $table) {
            // Cek apakah index sudah ada dengan query manual
            $indexes = $this->getExistingIndexes('sessions');

            if (!in_array('sessions_user_id_index', $indexes) && Schema::hasColumn('sessions', 'user_id')) {
                $table->index('user_id', 'sessions_user_id_index');
            }

            if (!in_array('sessions_last_activity_index', $indexes) && Schema::hasColumn('sessions', 'last_activity')) {
                $table->index('last_activity', 'sessions_last_activity_index');
            }
        });

        // Index untuk tabel lain yang mungkin belum ada
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action');
                $table->string('model_type')->nullable();
                $table->unsignedBigInteger('model_id')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('url')->nullable();
                $table->string('method', 10)->nullable();
                $table->timestamps();

                $table->index('user_id');
                $table->index(['model_type', 'model_id']);
                $table->index('action');
                $table->index('created_at');
            });
        }
    }

    private function getExistingIndexes(string $table): array
    {
        $indexes = [];
        $connection = Schema::getConnection();

        try {
            $result = $connection->select("SHOW INDEX FROM {$table}");
            foreach ($result as $row) {
                $indexes[] = $row->Key_name;
            }
        } catch (\Exception $e) {
            // Table mungkin belum ada
        }

        return array_unique($indexes);
    }

    public function down(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            $indexes = $this->getExistingIndexes('sessions');

            if (in_array('sessions_user_id_index', $indexes)) {
                $table->dropIndex('sessions_user_id_index');
            }

            if (in_array('sessions_last_activity_index', $indexes)) {
                $table->dropIndex('sessions_last_activity_index');
            }
        });

        Schema::dropIfExists('activity_logs');
    }
};
