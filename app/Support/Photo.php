<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Photos of instruments and users, stored below public/uploads. */
final class Photo
{
    /** Shared placeholder files: shown as "no photo" and never deleted. */
    private const array PLACEHOLDERS = ['', 'default.png', 'no-image.png'];

    public static function url(string $directory, ?string $filename): ?string
    {
        return self::exists($directory, $filename) ? asset("{$directory}/{$filename}") : null;
    }

    public static function store(string $directory, UploadedFile $photo, string $name): string
    {
        $filename = Str::slug($name).'-'.now()->toDateString().'-'.uniqid().'.'.$photo->extension();
        $photo->move(public_path($directory), $filename);

        return $filename;
    }

    public static function delete(string $directory, ?string $filename): void
    {
        if (self::exists($directory, $filename)) {
            File::delete(public_path("{$directory}/{$filename}"));
        }
    }

    private static function exists(string $directory, ?string $filename): bool
    {
        return ! in_array((string) $filename, self::PLACEHOLDERS, true)
            && is_file(public_path("{$directory}/{$filename}"));
    }
}
