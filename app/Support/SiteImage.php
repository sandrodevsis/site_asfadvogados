<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class SiteImage
{
    public static function store(mixed $file, string $directory, ?string $previousUrl = null): string
    {
        abort_unless($file instanceof UploadedFile, 422);

        self::deleteStored($previousUrl);

        $path = $file->store($directory, 'public');

        return '/storage/'.$path;
    }

    public static function deleteStored(?string $url): void
    {
        if (! is_string($url) || ! str_starts_with($url, '/storage/')) {
            return;
        }

        Storage::disk('public')->delete(substr($url, strlen('/storage/')));
    }
}
