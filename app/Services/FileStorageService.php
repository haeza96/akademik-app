<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class FileStorageService
{
    // store() menghasilkan nama file server-side; nama asli hanya metadata.
    public function store(UploadedFile $file, string $folder, string $disk): array
    {
        $name = str_replace(['/', '\\'], '_', $file->getClientOriginalName());
        $name = mb_strcut(preg_replace('/[\x00-\x1F\x7F]/u', '_', $name) ?? 'file', 0, 240, 'UTF-8');
        $metadata = [
            'disk' => $disk,
            'original_name' => $name ?: 'file',
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ];
        $path = $file->store($folder, $disk);
        if (! $path) {
            throw new RuntimeException('Gagal menyimpan file.');
        }

        return $metadata + ['path' => $path];
    }

    // DB rollback tidak membatalkan filesystem. Cleanup gagal dicatat.
    public function cleanup(string $disk, string $path): bool
    {
        try {
            if (! Storage::disk($disk)->delete($path)) {
                throw new RuntimeException("Gagal cleanup {$disk}:{$path}");
            }

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    public function downloadName(string $name): string
    {
        return str_replace(['/', '\\', '%'], '_', $name) ?: 'file';
    }
}
