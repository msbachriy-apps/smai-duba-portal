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

    /**
     * Handle uploading multiple images and removing selected existing paths.
     *
     * @param  array<int, string>  $currentPaths
     * @return array<int, string>
     */
    protected function handleMultipleImageUploads(
        Request $request,
        string $field,
        string $directory,
        array $currentPaths = []
    ): array {
        $toRemove = array_filter((array) $request->input("remove_{$field}", []));
        $kept = [];

        foreach ($currentPaths as $path) {
            if (! is_string($path) || $path === '') {
                continue;
            }
            if (in_array($path, $toRemove, true)) {
                $this->deleteStoredImage($path);

                continue;
            }
            $kept[] = $path;
        }

        if ($request->hasFile($field)) {
            foreach ((array) $request->file($field) as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $extension = strtolower($file->extension() ?: 'jpg');
                $filename = Str::uuid()->toString().'.'.$extension;
                $stored = $file->storeAs($directory, $filename, 'public');
                if ($stored) {
                    $kept[] = $stored;
                }
            }
        }

        return array_values(array_unique($kept));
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
