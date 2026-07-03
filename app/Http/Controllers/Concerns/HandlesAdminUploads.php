<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesAdminUploads
{
    protected function storePublicUpload(?UploadedFile $file, string $directory): ?string
    {
        if ($file === null) {
            return null;
        }

        $path = $file->store($directory, 'public');

        return $path;
    }

    protected function deletePublicUpload(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $storagePath = str_starts_with($path, 'storage/')
            ? substr($path, strlen('storage/'))
            : $path;

        if (Storage::disk('public')->exists($storagePath)) {
            Storage::disk('public')->delete($storagePath);
        }
    }

    protected function publicAssetPath(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        return str_starts_with($path, 'storage/') ? $path : 'storage/'.$path;
    }
}
