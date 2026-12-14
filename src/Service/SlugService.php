<?php

namespace App\Service;

use App\Entity\SlugRedirect;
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

    /**
     * Regenerates the slug of an edited entity (needs getId/getSlug/setSlug) from $text.
     * When the slug changes, the old one is remembered as a redirect so existing links keep working.
     * Call before flush.
     */
    public function updateSlug(object $entity, string $text): void
    {
        $class = $this->em->getClassMetadata($entity::class)->getName();
        $oldSlug = $entity->getSlug();
        $newSlug = $this->generateUnique($text, $class, current: $entity);

        if ($oldSlug === $newSlug) {
            return;
        }

        $entity->setSlug($newSlug);

        $repo = $this->em->getRepository(SlugRedirect::class);

        // the new slug is a live URL again – a redirect with the same slug would never be used
        if ($stale = $repo->findOneBy(['entityClass' => $class, 'oldSlug' => $newSlug])) {
            $this->em->remove($stale);
        }

        if ($oldSlug === null || $oldSlug === '' || $entity->getId() === null) {
            return;
        }

        $redirect = $repo->findOneBy(['entityClass' => $class, 'oldSlug' => $oldSlug]);
        if ($redirect) {
            $redirect->setTargetId($entity->getId());
        } else {
            $this->em->persist(new SlugRedirect($class, $oldSlug, $entity->getId()));
        }
    }

    /**
     * Finds the entity an old slug used to belong to, or null.
     *
     * @template T of object
     * @param class-string<T> $entityClass
     * @return T|null
     */
    public function findByOldSlug(string $entityClass, string $slug): ?object
    {
        $redirect = $this->em->getRepository(SlugRedirect::class)
            ->findOneBy(['entityClass' => $entityClass, 'oldSlug' => $slug]);

        return $redirect ? $this->em->find($entityClass, $redirect->getTargetId()) : null;
    }

    /**
     * Removes all redirects of an entity that is being deleted. Call before flush.
     */
    public function removeRedirects(object $entity): void
    {
        $class = $this->em->getClassMetadata($entity::class)->getName();
        $redirects = $this->em->getRepository(SlugRedirect::class)
            ->findBy(['entityClass' => $class, 'targetId' => $entity->getId()]);

        foreach ($redirects as $redirect) {
            $this->em->remove($redirect);
        }
    }
}
