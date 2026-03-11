#!/bin/bash

# Script untuk membuat struktur folder dan file kosong untuk HexaSchool
# Jalankan dengan: bash create-structure.sh

echo "🚀 Membuat struktur folder dan file untuk HexaSchool..."
echo "========================================================"

# ============================================
# SUPER ADMIN VIEWS
# ============================================

echo "📁 Membuat Super Admin views..."

# Buat direktori utama Super Admin
mkdir -p resources/views/super-admin/dashboard
mkdir -p resources/views/super-admin/backups
mkdir -p resources/views/super-admin/logs
mkdir -p resources/views/super-admin/system
mkdir -p resources/views/super-admin/settings

# Buat file-file kosong Super Admin
touch resources/views/super-admin/dashboard/index.blade.php
touch resources/views/super-admin/backups/index.blade.php
touch resources/views/super-admin/logs/index.blade.php
touch resources/views/super-admin/logs/show.blade.php
touch resources/views/super-admin/system/index.blade.php
touch resources/views/super-admin/system/maintenance.blade.php
touch resources/views/super-admin/settings/index.blade.php

# ============================================
# MISSING STUDENT & INSTRUCTOR VIEWS
# ============================================

echo "📁 Membuat Student dan Instructor views..."

# Buat direktori yang mungkin belum ada
mkdir -p resources/views/student
mkdir -p resources/views/instructor

# Buat file-file kosong student
touch resources/views/student/courses.blade.php
touch resources/views/student/certificates.blade.php

# Buat file-file kosong instructor
touch resources/views/instructor/courses.blade.php
touch resources/views/instructor/students.blade.php

# ============================================
# PUBLIC PAGES
# ============================================

echo "📁 Membuat public pages..."

# Buat file-file halaman publik
touch resources/views/contact.blade.php
touch resources/views/privacy.blade.php
touch resources/views/terms.blade.php

# ============================================
# EMAIL TEMPLATES
# ============================================

echo "📁 Membuat email templates..."

# Buat direktori email jika belum ada
mkdir -p resources/views/emails

# Buat file email template
touch resources/views/emails/verification.blade.php

# ============================================
# CONTROLLERS
# ============================================

echo "📁 Membuat Controllers..."

# Buat direktori Super Admin controllers jika belum ada
mkdir -p app/Http/Controllers/SuperAdmin

# Buat file controller baru
touch app/Http/Controllers/SuperAdmin/SettingsController.php

# ============================================
# DATABASE MIGRATIONS UNTUK FITUR LENGKAP
# ============================================

echo "📁 Membuat database migrations..."

# Buat migrations untuk fitur Course
touch database/migrations/$(date +%Y_%m_%d_%H%M%S)_create_courses_table.php
touch database/migrations/$(date +%Y_%m_%d_%H%M%S)_create_lessons_table.php
touch database/migrations/$(date +%Y_%m_%d_%H%M%S)_create_enrollments_table.php
touch database/migrations/$(date +%Y_%m_%d_%H%M%S)_create_certificates_table.php

# ============================================
# DATABASE FACTORIES
# ============================================

echo "📁 Membuat database factories..."

# Buat factories untuk testing
touch database/factories/RoleFactory.php
touch database/factories/TrackFactory.php
touch database/factories/PermissionFactory.php

# ============================================
# TESTS
# ============================================

echo "📁 Membuat test files..."

# Buat direktori test jika belum ada
mkdir -p tests/Feature/Auth
mkdir -p tests/Unit

# Buat test files (sudah ada dari sebelumnya, tapi kita pastikan)
touch tests/Feature/Auth/LoginTest.php
touch tests/Feature/Auth/RegistrationTest.php

# ============================================
# CONFIGURATION FILES
# ============================================

echo "📁 Membuat konfigurasi tambahan..."

# Buat file konfigurasi
touch config/permission.php
touch config/backup.php

# ============================================
# ROUTES UPDATE (TIDAK BISA DITOUCH, PERLU EDIT MANUAL)
# ============================================

echo "⚠️  Perhatian: File routes/web.php perlu diupdate manual!"
echo "   Silakan edit file routes/web.php untuk menambahkan route Super Admin yang lengkap."

# Buat backup route yang sudah ada
if [ -f routes/web.php ]; then
    cp routes/web.php routes/web.php.backup.$(date +%Y%m%d_%H%M%S)
    echo "✅ Backup routes/web.php dibuat"
fi

# ============================================
# LAYOUT UPDATES (TIDAK BISA DITOUCH, PERLU EDIT MANUAL)
# ============================================

echo "⚠️  Perhatian: File layout perlu diupdate manual!"
echo "   - resources/views/layouts/dashboard.blade.php (ubah method logout jadi DELETE)"
echo "   - resources/views/components/sidebar.blade.php (tambah menu Super Admin)"

# Buat backup layout files
if [ -f resources/views/layouts/dashboard.blade.php ]; then
    cp resources/views/layouts/dashboard.blade.php resources/views/layouts/dashboard.blade.php.backup.$(date +%Y%m%d_%H%M%S)
    echo "✅ Backup dashboard.blade.php dibuat"
fi

if [ -f resources/views/components/sidebar.blade.php ]; then
    cp resources/views/components/sidebar.blade.php resources/views/components/sidebar.blade.php.backup.$(date +%Y%m%d_%H%M%S)
    echo "✅ Backup sidebar.blade.php dibuat"
fi

# ============================================
# JAVASCRIPT/ALPINE UNTUK DASHBOARD
# ============================================

echo "📁 Membuat file JavaScript tambahan..."

# Buat direktori js jika belum ada
mkdir -p public/js

# Buat file JS untuk dashboard
touch public/js/dashboard.js
touch public/js/charts.js

# ============================================
# STORAGE LINK CHECK
# ============================================

echo "🔍 Memeriksa storage link..."
if [ ! -L public/storage ]; then
    echo "⚠️  Storage link belum ada. Jalankan: php artisan storage:link"
else
    echo "✅ Storage link sudah ada"
fi

# ============================================
# RINGKASAN
# ============================================

echo ""
echo "========================================================"
echo "✅ SELESAI! Struktur folder dan file telah dibuat."
echo "========================================================"
echo ""
echo "📊 RINGKASAN FILE YANG DIBUAT:"
echo "----------------------------------------"
echo "📁 Super Admin Views: 7 file"
echo "📁 Student Views: 2 file"
echo "📁 Instructor Views: 2 file"
echo "📁 Public Pages: 3 file"
echo "📁 Email Templates: 1 file"
echo "📁 Controllers: 1 file"
echo "📁 Database Migrations: 4 file"
echo "📁 Database Factories: 3 file"
echo "📁 JavaScript: 2 file"
echo "----------------------------------------"
echo "TOTAL: 25 file baru + backup files"
echo ""
echo "⚠️  FILE YANG PERLU DIEDIT MANUAL:"
echo "----------------------------------------"
echo "1. routes/web.php - Tambah route Super Admin"
echo "2. resources/views/layouts/dashboard.blade.php - Ubah method logout jadi DELETE"
echo "3. resources/views/components/sidebar.blade.php - Tambah menu Super Admin"
echo ""
echo "🔧 LANGKAH SELANJUTNYA:"
echo "----------------------------------------"
echo "1. Jalankan: php artisan storage:link (jika belum)"
echo "2. Edit file-file yang perlu diupdate manual"
echo "3. Jalankan: php artisan migrate (untuk migration baru)"
echo "4. Jalankan: php artisan db:seed (untuk seed data)"
echo ""
echo "🚀 Happy coding!"