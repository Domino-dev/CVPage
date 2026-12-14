<?php

namespace App\Twig;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Appends a version based on the file's modification time to an image from public/: {{ versioned_asset('images/me.jpg') }}
 * Uploading a new photo changes the URL, so neither the browser nor a CDN serves the old cached version.
 *
 * image_size('images/x.jpg') returns {width, height} (or null) so <img> can get its dimensions
 * and the page doesn't jump while images load.
 */
class AssetVersionExtension extends AbstractExtension
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/public')]
        private string $publicDir,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('versioned_asset', $this->versionedAsset(...)),
            new TwigFunction('image_size', $this->imageSize(...)),
        ];
    }

    public function versionedAsset(string $path): string
    {
        $path = ltrim($path, '/');
        $mtime = @filemtime($this->publicDir.'/'.$path);

        return '/'.$path.($mtime ? '?v='.$mtime : '');
    }

    /**
     * @return array{width: int, height: int}|null
     */
    public function imageSize(string $path): ?array
    {
        $size = @getimagesize($this->publicDir.'/'.ltrim($path, '/'));

        return $size ? ['width' => $size[0], 'height' => $size[1]] : null;
    }
}
