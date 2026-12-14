<?php

namespace App\Entity;

use App\Enum\ProjectType;
use App\Repository\ProjectRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
#[ORM\Table(name:'projects')]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(name:'short_description',length: 255)]
    private ?string $shortDescription = null;

    #[ORM\Column(name:'long_description',type: Types::TEXT)]
    private ?string $longDescription = null;

    #[ORM\Column(name:'slug',length: 255)]
    private string $slug;

    #[ORM\Column(name:'s_image',length: 255)]
    private ?string $sImage = null;

    #[ORM\Column(name:'m_image',length: 255)]
    private ?string $mImage = null;

    #[ORM\Column(enumType: ProjectType::class)]
    private ProjectType $type;

    #[ORM\Column(length: 255)]
    private string $skills;

    #[ORM\Column(name: 'is_enabled', type: Types::BOOLEAN, options: ['default' => false])]
    private bool $isEnabled = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(name: 'repository_url', length: 255, nullable: true)]
    private ?string $repositoryUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $role = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $duration = null;

    /** @var Collection<int, ProjectImage> */
    #[ORM\OneToMany(targetEntity: ProjectImage::class, mappedBy: 'project', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC', 'id' => 'ASC'])]
    private Collection $images;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $created = null;

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription): static
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function getLongDescription(): ?string
    {
        return $this->longDescription;
    }

    public function setLongDescription(string $longDescription): static
    {
        $this->longDescription = $longDescription;

        return $this;
    }

    public function getSlug(): string{
        return $this->slug;
    }

    public function setSlug(string $slug): static{
        $this->slug = $slug;

        return $this;
    }

    public function getType(): ProjectType{
        return $this->type;
    }

    public function setType(ProjectType $type): static{
        $this->type = $type;

        return $this;
    }

    public function getSkills(): string{
        return $this->skills;
    }

    public function setSkills(string $skills): static{
        $this->skills = $skills;

        return $this;
    }

    public function getSImage(): ?string
    {
        return $this->sImage;
    }

    public function setSImage(?string $sImage): static
    {
        $this->sImage = $sImage;

        return $this;
    }

    public function getMImage(): ?string
    {
        return $this->mImage;
    }

    public function setMImage(?string $mImage): static
    {
        $this->mImage = $mImage;

        return $this;
    }

    public function isEnabled(): bool
    {
        return $this->isEnabled;
    }

    public function setIsEnabled(bool $isEnabled): static
    {
        $this->isEnabled = $isEnabled;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getRepositoryUrl(): ?string
    {
        return $this->repositoryUrl;
    }

    public function setRepositoryUrl(?string $repositoryUrl): static
    {
        $this->repositoryUrl = $repositoryUrl;

        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getDuration(): ?string
    {
        return $this->duration;
    }

    public function setDuration(?string $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    /** @return Collection<int, ProjectImage> */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(ProjectImage $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setProject($this);
        }

        return $this;
    }

    public function removeImage(ProjectImage $image): static
    {
        $this->images->removeElement($image);

        return $this;
    }

    public function getDate(): ?DateTime
    {
        return $this->date;
    }

    public function setDate(DateTime $date): static
    {
        $this->date = $date;
        return $this;
    }

    public function getCreated(): ?\DateTime
    {
        return $this->created;
    }

    public function setCreated(\DateTime $created): static
    {
        $this->created = $created;

        return $this;
    }
}
