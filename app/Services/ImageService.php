<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];

    public function store(UploadedFile $file, string $directory, int $maxWidth = 1200): string
    {
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            throw new \InvalidArgumentException('Unsupported or unsafe image file type.');
        }

        $filename = Str::uuid() . '.' . $ext;
        $path = $file->storeAs($directory, $filename, 'public');
        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function storeMultiple(array $files, string $directory): array
    {
        return array_map(fn($f) => $this->store($f, $directory), $files);
    }
}
