<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

class ImageOptimizationService
{
    public const POST_COVER_WIDTH  = 1200; // 1.91:1 Open Graph standard
    public const POST_COVER_HEIGHT = 630;
    public const AVATAR_SIZE       = 400;  // 400x400 retina square
    public const QUALITY           = 80;

    public function __construct(
        private ImageManager $imageManager
    ) {}

    public function optimizePostCover(string $storagePath): string
    {
        return $this->optimizeToWebp($storagePath, self::POST_COVER_WIDTH, self::POST_COVER_HEIGHT, 'post cover');
    }

    public function optimizeAvatar(string $storagePath): string
    {
        return $this->optimizeToWebp($storagePath, self::AVATAR_SIZE, self::AVATAR_SIZE, 'avatar');
    }

    private function optimizeToWebp(string $storagePath, int $width, int $height, string $label): string
    {
        try {
            $disk = Storage::disk('public');

            if (! $disk->exists($storagePath)) {
                Log::warning("ImageOptimizationService: {$label} not found", ['path' => $storagePath]);
                return $storagePath;
            }

            $fullPath = $disk->path($storagePath);
            // Capture original size BEFORE converting/deleting the source file.
            $oldSize  = $this->humanFileSize($fullPath);

            $pathInfo    = pathinfo($storagePath);
            $newPath     = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
            $newFullPath = $disk->path($newPath);

            $this->imageManager
                ->read($fullPath)
                ->cover($width, $height)
                ->toWebp(self::QUALITY)
                ->save($newFullPath);

            // Delete original only after the WebP write succeeds.
            if ($newPath !== $storagePath) {
                $disk->delete($storagePath);
            }

            Log::info("ImageOptimizationService: {$label} optimized", [
                'original' => $storagePath,
                'new'      => $newPath,
                'old_size' => $oldSize,
                'new_size' => $this->humanFileSize($newFullPath),
            ]);

            return $newPath;
        } catch (\Throwable $e) {
            Log::error("ImageOptimizationService: {$label} failed", [
                'path'  => $storagePath,
                'error' => $e->getMessage(),
            ]);

            // Keep original path on failure so the image isn't lost.
            return $storagePath;
        }
    }

    private function humanFileSize(string $fullPath): string
    {
        if (! file_exists($fullPath)) {
            return 'unknown';
        }

        $bytes = filesize($fullPath);

        return match (true) {
            $bytes >= 1048576 => round($bytes / 1048576, 2) . ' MB',
            $bytes >= 1024    => round($bytes / 1024, 2) . ' KB',
            default           => $bytes . ' bytes',
        };
    }
}
