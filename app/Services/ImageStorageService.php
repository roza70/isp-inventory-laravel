<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageStorageService
{
    /**
     * Delete an image from the correct storage disk.
     */
    public function delete(?string $path): void
    {
        if (!$path) {
            return;
        }

        // Do not attempt to delete a complete external URL.
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return;
        }

        // Delete from Cloudinary if the file exists there.
        if (Storage::disk('cloudinary')->exists($path)) {
            Storage::disk('cloudinary')->delete($path);

            return;
        }

        // Otherwise, support existing local public images.
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}