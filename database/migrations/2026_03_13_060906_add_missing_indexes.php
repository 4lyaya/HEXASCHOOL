<?php
// database/migrations/2026_03_13_060906_add_missing_indexes.php
// GANTI dengan kode ini (cek index sebelum create)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CEK INDEX SEBELUM CREATE - Certificates
        if (Schema::hasTable('certificates')) {
            $indexes = $this->getExistingIndexes('certificates');

            if (!in_array('certificates_verification_code_index', $indexes) && Schema::hasColumn('certificates', 'verification_code')) {
                Schema::table('certificates', function (Blueprint $table) {
                    $table->index('verification_code', 'certificates_verification_code_index');
                });
            }
        }

        // Discussions
        if (Schema::hasTable('discussions')) {
            $indexes = $this->getExistingIndexes('discussions');

            if (!in_array('discussions_course_id_type_created_at_index', $indexes)) {
                Schema::table('discussions', function (Blueprint $table) {
                    $table->index(['course_id', 'type', 'created_at'], 'discussions_course_id_type_created_at_index');
                });
            }

            if (!in_array('discussions_user_id_created_at_index', $indexes)) {
                Schema::table('discussions', function (Blueprint $table) {
                    $table->index(['user_id', 'created_at'], 'discussions_user_id_created_at_index');
                });
            }

            // FullText - cek dulu apakah sudah ada
            try {
                Schema::table('discussions', function (Blueprint $table) {
                    $table->fullText(['title', 'content'], 'discussions_title_content_fulltext');
                });
            } catch (\Exception $e) {
                // Abaikan jika sudah ada
            }
        }

        // Lesson Progress
        if (Schema::hasTable('lesson_progress')) {
            $indexes = $this->getExistingIndexes('lesson_progress');

            if (!in_array('lesson_progress_user_id_lesson_id_index', $indexes)) {
                Schema::table('lesson_progress', function (Blueprint $table) {
                    $table->index(['user_id', 'lesson_id'], 'lesson_progress_user_id_lesson_id_index');
                });
            }

            if (!in_array('lesson_progress_enrollment_id_status_index', $indexes)) {
                Schema::table('lesson_progress', function (Blueprint $table) {
                    $table->index(['enrollment_id', 'status'], 'lesson_progress_enrollment_id_status_index');
                });
            }
        }

        // Enrollments
        if (Schema::hasTable('enrollments')) {
            $indexes = $this->getExistingIndexes('enrollments');

            if (!in_array('enrollments_user_id_status_course_id_index', $indexes)) {
                Schema::table('enrollments', function (Blueprint $table) {
                    $table->index(['user_id', 'status', 'course_id'], 'enrollments_user_id_status_course_id_index');
                });
            }

            if (!in_array('enrollments_course_id_status_index', $indexes)) {
                Schema::table('enrollments', function (Blueprint $table) {
                    $table->index(['course_id', 'status'], 'enrollments_course_id_status_index');
                });
            }
        }

        // Certificates lainnya
        if (Schema::hasTable('certificates')) {
            $indexes = $this->getExistingIndexes('certificates');

            if (!in_array('certificates_user_id_issued_at_index', $indexes)) {
                Schema::table('certificates', function (Blueprint $table) {
                    $table->index(['user_id', 'issued_at'], 'certificates_user_id_issued_at_index');
                });
            }
        }
    }

    public function down(): void
    {
        // Hapus index dengan pengecekan
        if (Schema::hasTable('certificates')) {
            $indexes = $this->getExistingIndexes('certificates');

            if (in_array('certificates_verification_code_index', $indexes)) {
                Schema::table('certificates', function (Blueprint $table) {
                    $table->dropIndex('certificates_verification_code_index');
                });
            }

            if (in_array('certificates_user_id_issued_at_index', $indexes)) {
                Schema::table('certificates', function (Blueprint $table) {
                    $table->dropIndex('certificates_user_id_issued_at_index');
                });
            }
        }

        if (Schema::hasTable('discussions')) {
            $indexes = $this->getExistingIndexes('discussions');

            if (in_array('discussions_course_id_type_created_at_index', $indexes)) {
                Schema::table('discussions', function (Blueprint $table) {
                    $table->dropIndex('discussions_course_id_type_created_at_index');
                });
            }

            if (in_array('discussions_user_id_created_at_index', $indexes)) {
                Schema::table('discussions', function (Blueprint $table) {
                    $table->dropIndex('discussions_user_id_created_at_index');
                });
            }

            // Drop fulltext
            try {
                Schema::table('discussions', function (Blueprint $table) {
                    $table->dropFullText('discussions_title_content_fulltext');
                });
            } catch (\Exception $e) {
                // Abaikan jika error
            }
        }

        if (Schema::hasTable('lesson_progress')) {
            $indexes = $this->getExistingIndexes('lesson_progress');

            if (in_array('lesson_progress_user_id_lesson_id_index', $indexes)) {
                Schema::table('lesson_progress', function (Blueprint $table) {
                    $table->dropIndex('lesson_progress_user_id_lesson_id_index');
                });
            }

            if (in_array('lesson_progress_enrollment_id_status_index', $indexes)) {
                Schema::table('lesson_progress', function (Blueprint $table) {
                    $table->dropIndex('lesson_progress_enrollment_id_status_index');
                });
            }
        }

        if (Schema::hasTable('enrollments')) {
            $indexes = $this->getExistingIndexes('enrollments');

            if (in_array('enrollments_user_id_status_course_id_index', $indexes)) {
                Schema::table('enrollments', function (Blueprint $table) {
                    $table->dropIndex('enrollments_user_id_status_course_id_index');
                });
            }

            if (in_array('enrollments_course_id_status_index', $indexes)) {
                Schema::table('enrollments', function (Blueprint $table) {
                    $table->dropIndex('enrollments_course_id_status_index');
                });
            }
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
};
