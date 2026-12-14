<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    /**
     * Simpan gambar ke disk 'public' (storage/app/public/{dir}) dan kembalikan path relatifnya.
     */
    public function store(UploadedFile $file, string $dir): string
    {
        return $file->store($dir, 'public');
    }

    /**
     * Hapus file lama hanya jika berupa file lokal (bukan URL eksternal dari seeder).
     */
    public function deleteIfLocal(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }
}
