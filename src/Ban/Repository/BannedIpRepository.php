<?php

declare(strict_types=1);

namespace App\Ban\Repository;

use App\Ban\Entity\BannedIp;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\DBAL\Types\Types;

/**
 * @extends ServiceEntityRepository<BannedIp>
 */
final class BannedIpRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BannedIp::class);
    }

    public function isIpBanned(string $ip): bool
    {
        $result = $this->createQueryBuilder('b')
            ->select('1')
            ->where('b.ip = :ip')
            ->andWhere('b.expiresAt IS NULL OR b.expiresAt > :now')
            ->setParameter('ip', $ip)
            ->setParameter('now', new DateTimeImmutable(), Types::DATETIME_IMMUTABLE)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        return $result !== null;
    }

    public function purgeExpired(): int
    {
        return $this->createQueryBuilder('b')
            ->delete()
            ->where('b.expiresAt IS NOT NULL')
            ->andWhere('b.expiresAt <= :now')
            ->setParameter('now', new DateTimeImmutable(), Types::DATETIME_IMMUTABLE)
            ->getQuery()
            ->execute();
    }
}
