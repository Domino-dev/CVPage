<?php

namespace App\Twig;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Přidá k obrázku z public/ verzi podle data změny souboru: {{ versioned_asset('images/me.jpg') }}
 * Po nahrání nové fotky se změní URL, takže prohlížeč ani CDN nevrátí starou verzi z cache.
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
        ];
    }

    public function versionedAsset(string $path): string
    {
        $path = ltrim($path, '/');
        $mtime = @filemtime($this->publicDir.'/'.$path);

        return '/'.$path.($mtime ? '?v='.$mtime : '');
    }
}
