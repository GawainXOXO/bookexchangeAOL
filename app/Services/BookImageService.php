<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookImageService
{
    /** Simpan cover ke storage/app/public/books dengan nama acak (aman & tidak bentrok). */
    public function store(UploadedFile $file): string
    {
        return $file->store('books', 'public');
    }

    /** Hapus cover hasil upload. Gambar seed di public/images tidak disentuh. */
    public function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
