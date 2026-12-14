<?php

namespace App\Entity;

use App\Repository\SlugRedirectRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Old slug of a renamed entity – the public detail redirects it (301) to the current URL,
 * so links shared before the rename keep working.
 */
#[ORM\Entity(repositoryClass: SlugRedirectRepository::class)]
#[ORM\Table(name: 'slug_redirects')]
#[ORM\UniqueConstraint(name: 'uniq_slug_redirect', columns: ['entity_class', 'old_slug'])]
class SlugRedirect
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'entity_class', length: 255)]
    private string $entityClass;

    #[ORM\Column(name: 'old_slug', length: 255)]
    private string $oldSlug;

    #[ORM\Column(name: 'target_id')]
    private int $targetId;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $created;

    public function __construct(string $entityClass, string $oldSlug, int $targetId)
    {
        $this->entityClass = $entityClass;
        $this->oldSlug = $oldSlug;
        $this->targetId = $targetId;
        $this->created = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntityClass(): string
    {
        return $this->entityClass;
    }

    public function getOldSlug(): string
    {
        return $this->oldSlug;
    }

    public function getTargetId(): int
    {
        return $this->targetId;
    }

    public function setTargetId(int $targetId): static
    {
        $this->targetId = $targetId;

        return $this;
    }

    public function getCreated(): \DateTimeImmutable
    {
        return $this->created;
    }
}
