<?php

namespace App\Service;

use Cocur\Slugify\Slugify;
use Doctrine\ORM\EntityManagerInterface;

class SlugService
{
    private Slugify $slugify;

    public function __construct(
        private EntityManagerInterface $em,
    ) {
        $this->slugify = new Slugify();
    }

    /**
     * @param object|null $current the entity being edited – its own slug does not count as a collision
     */
    public function generateUnique(string $text, string $entityClass, string $field = 'slug', ?object $current = null): string
    {
        $base = $this->slugify->slugify($text);
        $slug = $base;
        $i = 1;

        $repo = $this->em->getRepository($entityClass);

        while (($found = $repo->findOneBy([$field => $slug])) && $found !== $current) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}