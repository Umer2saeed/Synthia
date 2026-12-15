<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class CategoryImageService
{
    private const WIDTH   = 1200;
    private const HEIGHT  = 675;   // 16:9
    private const QUALITY = 82;

    public function __construct(private ImageManager $images) {}

    /* Crop to 16:9, convert to WebP, store on the public disk. Returns the stored path. */
    public function store(UploadedFile $file): string
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('categories');

        $path = 'categories/' . Str::uuid() . '.webp';

        $this->images
            ->read($file->getRealPath())
            ->cover(self::WIDTH, self::HEIGHT)
            ->toWebp(self::QUALITY)
            ->save($disk->path($path));

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
