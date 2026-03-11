<?php
// database/migrations/2026_03_11_050000_add_indexes_to_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Index untuk tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->index('email', 'users_email_index');
            $table->index('username', 'users_username_index');
            $table->index('track_id', 'users_track_id_index');
            $table->index('is_active', 'users_is_active_index');
            $table->index('created_at', 'users_created_at_index');
        });

        // Index untuk password_reset_tokens
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->index('email', 'password_reset_tokens_email_index');
            $table->index('created_at', 'password_reset_tokens_created_at_index');
        });

        // Index untuk sessions - dengan pengecekan
        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                if (!Schema::hasIndex('sessions', 'sessions_user_id_index')) {
                    $table->index('user_id', 'sessions_user_id_index');
                }
                if (!Schema::hasIndex('sessions', 'sessions_last_activity_index')) {
                    $table->index('last_activity', 'sessions_last_activity_index');
                }
            });
        }

        // Index untuk role_permission
        Schema::table('role_permission', function (Blueprint $table) {
            $table->index('role_id', 'role_permission_role_id_index');
            $table->index('permission_id', 'role_permission_permission_id_index');
        });

        // Index untuk user_role
        Schema::table('user_role', function (Blueprint $table) {
            $table->index('user_id', 'user_role_user_id_index');
            $table->index('role_id', 'user_role_role_id_index');
            $table->index('assigned_by', 'user_role_assigned_by_index');
        });

        // Index untuk tracks
        Schema::table('tracks', function (Blueprint $table) {
            $table->index('slug', 'tracks_slug_index');
            $table->index('is_active', 'tracks_is_active_index');
            $table->index('order', 'tracks_order_index');
        });
    }

    public function down(): void
    {
        // Hapus index dengan aman
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['users_email_index']);
            $table->dropIndex(['users_username_index']);
            $table->dropIndex(['users_track_id_index']);
            $table->dropIndex(['users_is_active_index']);
            $table->dropIndex(['users_created_at_index']);
        });

        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropIndex(['password_reset_tokens_email_index']);
            $table->dropIndex(['password_reset_tokens_created_at_index']);
        });

        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->dropIndex(['sessions_user_id_index']);
                $table->dropIndex(['sessions_last_activity_index']);
            });
        }

        Schema::table('role_permission', function (Blueprint $table) {
            $table->dropIndex(['role_permission_role_id_index']);
            $table->dropIndex(['role_permission_permission_id_index']);
        });

        Schema::table('user_role', function (Blueprint $table) {
            $table->dropIndex(['user_role_user_id_index']);
            $table->dropIndex(['user_role_role_id_index']);
            $table->dropIndex(['user_role_assigned_by_index']);
        });

        Schema::table('tracks', function (Blueprint $table) {
            $table->dropIndex(['tracks_slug_index']);
            $table->dropIndex(['tracks_is_active_index']);
            $table->dropIndex(['tracks_order_index']);
        });
    }
};
