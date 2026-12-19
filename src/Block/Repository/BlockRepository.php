<?php

declare(strict_types=1);

namespace App\Block\Repository;

use App\Block\Entity\Block;
use App\Block\Enum\BlockVisibility;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Block>
 */
class BlockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Block::class);
    }

    /**
     * @param BlockVisibility[] $allowedVisibilities
     * @return Block[]
     */
    public function findActiveByGroup(string $group, array $allowedVisibilities): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.groupName = :group')
            ->andWhere('b.isEnabled = :enabled')
            ->andWhere('b.visibility IN (:visibilities)')
            ->setParameter('group', $group)
            ->setParameter('enabled', true)
            ->setParameter('visibilities', $allowedVisibilities)
            ->orderBy('b.position', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
