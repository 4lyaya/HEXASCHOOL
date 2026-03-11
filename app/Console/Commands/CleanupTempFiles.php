<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class CleanupTempFiles extends Command
{
    protected $signature = 'files:cleanup-temp {--days=7 : Files older than this many days}';
    protected $description = 'Clean up temporary files';

    public function handle()
    {
        $days = $this->option('days');
        $cutoff = now()->subDays($days);

        $paths = [
            storage_path('app/temp'),
            storage_path('app/public/temp'),
            public_path('uploads/temp'),
        ];

        $deletedCount = 0;
        $deletedSize = 0;

        foreach ($paths as $path) {
            if (!File::exists($path)) continue;

            $files = File::allFiles($path);

            foreach ($files as $file) {
                if (File::lastModified($file) < $cutoff->timestamp) {
                    $deletedSize += File::size($file);
                    File::delete($file);
                    $deletedCount++;
                }
            }
        }

        $this->info("Deleted {$deletedCount} files (" . $this->formatBytes($deletedSize) . ")");
        Log::info('Temp files cleaned up', ['count' => $deletedCount, 'size' => $deletedSize]);
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
