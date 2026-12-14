<?php

namespace App\Service;

use Imagine\Gd\Imagine as GdImagine;

/**
 * Creates WebP copies of JPEG/PNG images (photo.jpg → photo.webp in the same folder).
 * Templates serve them via <picture> with the original as a fallback (Twig function webp_asset()).
 */
class WebpConverter
{
    public const QUALITY = 80;

    public static function webpPath(string $path): string
    {
        return preg_replace('/\.[^.\/\\\\]+$/', '', $path).'.webp';
    }

    /**
     * Whether the WebP copy exists and is not older than the original (the original may have been replaced).
     */
    public static function isFresh(string $sourcePath): bool
    {
        $webp = self::webpPath($sourcePath);

        return is_file($webp) && filemtime($webp) >= filemtime($sourcePath);
    }

    /**
     * @return bool true when a WebP copy was written, false when an up-to-date one already existed
     */
    public function convert(string $sourcePath, bool $force = false): bool
    {
        if (!$force && self::isFresh($sourcePath)) {
            return false;
        }

        (new GdImagine())->open($sourcePath)->save(self::webpPath($sourcePath), [
            'webp_quality' => self::QUALITY,
        ]);

        return true;
    }
}
