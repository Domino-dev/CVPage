<?php

namespace App\Twig;

use App\Entity\Profile;
use App\Repository\ProfileRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Zpřístupní profil ve všech šablonách (např. v patičce): {{ site_profile().email }}
 */
class ProfileExtension extends AbstractExtension
{
    private ?Profile $profile = null;
    private bool $loaded = false;

    public function __construct(
        private ProfileRepository $profileRepository,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('site_profile', $this->getProfile(...)),
        ];
    }

    public function getProfile(): ?Profile
    {
        if (!$this->loaded) {
            $this->profile = $this->profileRepository->findOneBy([]);
            $this->loaded = true;
        }

        return $this->profile;
    }
}
