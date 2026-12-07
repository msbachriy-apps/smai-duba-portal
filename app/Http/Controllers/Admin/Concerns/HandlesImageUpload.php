<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Handle image upload, replacement (deleting old file), and explicit removal.
     */
    protected function handleImageUpload(
        Request $request,
        string $field,
        string $directory,
        ?string $currentPath = null
    ): ?string {
        if ($request->boolean("remove_{$field}")) {
            $this->deleteStoredImage($currentPath);

            return null;
        }

        if ($request->hasFile($field)) {
            $this->deleteStoredImage($currentPath);

            $file = $request->file($field);
            $extension = strtolower($file->extension() ?: 'jpg');
            $filename = Str::uuid()->toString().'.'.$extension;

            return $file->storeAs($directory, $filename, 'public');
        }

        return $currentPath;
    }

    protected function deleteStoredImage(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', 'seeders/'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
