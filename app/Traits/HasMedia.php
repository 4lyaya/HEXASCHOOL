<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasMedia
{
    /**
     * Upload a file
     */
    public function uploadFile(UploadedFile $file, string $path = 'uploads', string $disk = 'public'): string
    {
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        return $file->storeAs($path, $filename, $disk);
    }

    /**
     * Upload multiple files
     */
    public function uploadFiles(array $files, string $path = 'uploads', string $disk = 'public'): array
    {
        $uploaded = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $uploaded[] = $this->uploadFile($file, $path, $disk);
            }
        }

        return $uploaded;
    }

    /**
     * Delete a file
     */
    public function deleteFile(?string $path, string $disk = 'public'): bool
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }

    /**
     * Delete multiple files
     */
    public function deleteFiles(array $paths, string $disk = 'public'): bool
    {
        $success = true;

        foreach ($paths as $path) {
            if (!$this->deleteFile($path, $disk)) {
                $success = false;
            }
        }

        return $success;
    }

    /**
     * Get file URL
     */
    public function getFileUrl(?string $path, string $disk = 'public'): ?string
    {
        if (!$path) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }

    /**
     * Get file size
     */
    public function getFileSize(?string $path, string $disk = 'public'): ?int
    {
        if (!$path || !Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->size($path);
    }

    /**
     * Get file mime type
     */
    public function getFileMimeType(?string $path, string $disk = 'public'): ?string
    {
        if (!$path || !Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->mimeType($path);
    }

    /**
     * Move file to new location
     */
    public function moveFile(string $oldPath, string $newPath, string $disk = 'public'): bool
    {
        if (!Storage::disk($disk)->exists($oldPath)) {
            return false;
        }

        return Storage::disk($disk)->move($oldPath, $newPath);
    }

    /**
     * Copy file to new location
     */
    public function copyFile(string $sourcePath, string $destPath, string $disk = 'public'): bool
    {
        if (!Storage::disk($disk)->exists($sourcePath)) {
            return false;
        }

        return Storage::disk($disk)->copy($sourcePath, $destPath);
    }
}
