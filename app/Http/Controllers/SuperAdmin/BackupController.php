<?php
// app/Http/Controllers/SuperAdmin/BackupController.php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    protected $backupDisk;
    protected $backupPath;

    public function __construct()
    {
        $this->backupDisk = Storage::disk('local');
        $this->backupPath = 'backups';

        // Create backup directory if it doesn't exist
        if (!$this->backupDisk->exists($this->backupPath)) {
            $this->backupDisk->makeDirectory($this->backupPath);
        }
    }

    /**
     * Display a listing of backups.
     */
    public function index(): View
    {
        $backups = [];
        $files = $this->backupDisk->files($this->backupPath);

        foreach ($files as $file) {
            if (
                pathinfo($file, PATHINFO_EXTENSION) === 'sql' ||
                pathinfo($file, PATHINFO_EXTENSION) === 'zip'
            ) {

                $backups[] = [
                    'name' => basename($file),
                    'path' => $file,
                    'size' => $this->formatBytes($this->backupDisk->size($file)),
                    'last_modified' => date('Y-m-d H:i:s', $this->backupDisk->lastModified($file)),
                    'type' => pathinfo($file, PATHINFO_EXTENSION),
                ];
            }
        }

        // Sort by last modified (newest first)
        usort($backups, function ($a, $b) {
            return strtotime($b['last_modified']) - strtotime($a['last_modified']);
        });

        $stats = [
            'total_backups' => count($backups),
            'total_size' => $this->getTotalBackupSize($backups),
            'last_backup' => !empty($backups) ? $backups[0]['last_modified'] : 'Never',
        ];

        return view('super-admin.backups.index', compact('backups', 'stats'));
    }

    /**
     * Create a new backup.
     */
    public function create(Request $request): RedirectResponse
    {
        $request->validate([
            'type' => 'required|in:database,files,full',
        ]);

        try {
            $type = $request->type;
            $timestamp = now()->format('Y-m-d-His');

            switch ($type) {
                case 'database':
                    $filename = "database-backup-{$timestamp}.sql";
                    $this->backupDatabase($filename);
                    break;

                case 'files':
                    $filename = "files-backup-{$timestamp}.zip";
                    $this->backupFiles($filename);
                    break;

                case 'full':
                    $filename = "full-backup-{$timestamp}.zip";
                    $this->backupFull($filename);
                    break;
            }

            Log::info('Backup created', [
                'type' => $type,
                'filename' => $filename,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('super-admin.backups')
                ->with('success', "Backup {$type} berhasil dibuat.");
        } catch (\Exception $e) {
            Log::error('Backup failed: ' . $e->getMessage());
            return redirect()->route('super-admin.backups')
                ->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    /**
     * Download a backup file.
     */
    public function download(string $backup): BinaryFileResponse|RedirectResponse
    {
        $filePath = $this->backupPath . '/' . $backup;

        if (!$this->backupDisk->exists($filePath)) {
            return redirect()->route('super-admin.backups')
                ->with('error', 'File backup tidak ditemukan.');
        }

        Log::info('Backup downloaded', [
            'filename' => $backup,
            'user_id' => auth()->id()
        ]);

        return response()->download(
            storage_path('app/' . $filePath),
            $backup
        );
    }

    /**
     * Delete a backup file.
     */
    public function destroy(string $backup): RedirectResponse
    {
        $filePath = $this->backupPath . '/' . $backup;

        if (!$this->backupDisk->exists($filePath)) {
            return redirect()->route('super-admin.backups')
                ->with('error', 'File backup tidak ditemukan.');
        }

        try {
            $this->backupDisk->delete($filePath);

            Log::info('Backup deleted', [
                'filename' => $backup,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('super-admin.backups')
                ->with('success', 'Backup berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.backups')
                ->with('error', 'Gagal menghapus backup: ' . $e->getMessage());
        }
    }

    /**
     * Restore from backup.
     */
    public function restore(Request $request, string $backup): RedirectResponse
    {
        $filePath = $this->backupPath . '/' . $backup;

        if (!$this->backupDisk->exists($filePath)) {
            return redirect()->route('super-admin.backups')
                ->with('error', 'File backup tidak ditemukan.');
        }

        $request->validate([
            'type' => 'required|in:database,files',
        ]);

        try {
            $type = $request->type;

            if ($type === 'database') {
                $this->restoreDatabase($filePath);
            } else {
                $this->restoreFiles($filePath);
            }

            Log::info('Backup restored', [
                'type' => $type,
                'filename' => $backup,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('super-admin.backups')
                ->with('success', 'Restore berhasil dilakukan.');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.backups')
                ->with('error', 'Gagal melakukan restore: ' . $e->getMessage());
        }
    }

    /**
     * Backup database.
     */
    private function backupDatabase(string $filename): void
    {
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');

        $dumpPath = storage_path('app/' . $this->backupPath . '/' . $filename);

        // Gunakan mysqldump (pastikan path-nya benar)
        $command = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > %s',
            escapeshellarg($dbHost),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($dumpPath)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('Database backup failed.');
        }
    }

    /**
     * Backup files.
     */
    private function backupFiles(string $filename): void
    {
        $zipFile = storage_path('app/' . $this->backupPath . '/' . $filename);
        $zip = new \ZipArchive();

        if ($zip->open($zipFile, \ZipArchive::CREATE) !== true) {
            throw new \Exception('Cannot create zip file.');
        }

        // Backup storage files
        $this->addFolderToZip(storage_path('app/public'), 'public', $zip);

        // Backup uploaded files
        if (File::exists(public_path('uploads'))) {
            $this->addFolderToZip(public_path('uploads'), 'uploads', $zip);
        }

        $zip->close();
    }

    /**
     * Full backup (database + files).
     */
    private function backupFull(string $filename): void
    {
        $zipFile = storage_path('app/' . $this->backupPath . '/' . $filename);
        $zip = new \ZipArchive();

        if ($zip->open($zipFile, \ZipArchive::CREATE) !== true) {
            throw new \Exception('Cannot create zip file.');
        }

        // Backup database to temp file
        $tempDbFile = storage_path('app/temp_db.sql');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');

        $command = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > %s',
            escapeshellarg($dbHost),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($tempDbFile)
        );

        exec($command, $output, $returnVar);

        if ($returnVar === 0 && File::exists($tempDbFile)) {
            $zip->addFile($tempDbFile, 'database/database.sql');
        }

        // Backup files
        $this->addFolderToZip(storage_path('app/public'), 'storage/public', $zip);

        if (File::exists(public_path('uploads'))) {
            $this->addFolderToZip(public_path('uploads'), 'public/uploads', $zip);
        }

        $zip->close();

        // Clean up temp file
        if (File::exists($tempDbFile)) {
            File::delete($tempDbFile);
        }
    }

    /**
     * Add folder to zip recursively.
     */
    private function addFolderToZip(string $folder, string $zipFolder, \ZipArchive $zip): void
    {
        if (!File::exists($folder)) {
            return;
        }

        $files = File::allFiles($folder);

        foreach ($files as $file) {
            $relativePath = $zipFolder . '/' . $file->getRelativePathname();
            $zip->addFile($file->getRealPath(), $relativePath);
        }
    }

    /**
     * Restore database from backup.
     */
    private function restoreDatabase(string $backupPath): void
    {
        $fullPath = storage_path('app/' . $backupPath);

        if (!File::exists($fullPath)) {
            throw new \Exception('Backup file not found.');
        }

        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');

        // Drop all tables first
        Artisan::call('db:wipe', ['--force' => true]);

        // Restore from backup
        $command = sprintf(
            'mysql --host=%s --user=%s --password=%s %s < %s',
            escapeshellarg($dbHost),
            escapeshellarg($dbUser),
            escapeshellarg($dbPass),
            escapeshellarg($dbName),
            escapeshellarg($fullPath)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('Database restore failed.');
        }
    }

    /**
     * Restore files from backup.
     */
    private function restoreFiles(string $backupPath): void
    {
        $fullPath = storage_path('app/' . $backupPath);

        if (!File::exists($fullPath)) {
            throw new \Exception('Backup file not found.');
        }

        $zip = new \ZipArchive();

        if ($zip->open($fullPath) !== true) {
            throw new \Exception('Cannot open zip file.');
        }

        // Extract to temp directory
        $tempDir = storage_path('app/temp_restore');
        if (!File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $zip->extractTo($tempDir);
        $zip->close();

        // Restore public storage
        if (File::exists($tempDir . '/storage/public')) {
            File::copyDirectory($tempDir . '/storage/public', storage_path('app/public'));
        }

        // Restore uploads
        if (File::exists($tempDir . '/public/uploads')) {
            File::copyDirectory($tempDir . '/public/uploads', public_path('uploads'));
        }

        // Clean up
        File::deleteDirectory($tempDir);
    }

    /**
     * Get total backup size.
     */
    private function getTotalBackupSize(array $backups): string
    {
        $totalSize = 0;

        foreach ($backups as $backup) {
            $size = $backup['size'];
            // Convert to bytes
            if (strpos($size, 'KB') !== false) {
                $totalSize += floatval($size) * 1024;
            } elseif (strpos($size, 'MB') !== false) {
                $totalSize += floatval($size) * 1024 * 1024;
            } elseif (strpos($size, 'GB') !== false) {
                $totalSize += floatval($size) * 1024 * 1024 * 1024;
            } else {
                $totalSize += floatval($size);
            }
        }

        return $this->formatBytes($totalSize);
    }

    /**
     * Format bytes to human readable format.
     */
    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
