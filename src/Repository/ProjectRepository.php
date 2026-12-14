<?php

namespace App\Repository;

use App\Entity\Project;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    /**
     * Other visible projects for the "Další projekty" section on the detail page, newest first.
     *
     * @return Project[]
     */
    public function findOtherVisible(Project $current, int $limit = 3): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.isEnabled = true')
            ->andWhere('p != :current')
            ->setParameter('current', $current)
            ->orderBy('p.date', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
