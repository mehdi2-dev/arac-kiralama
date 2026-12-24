<?php

namespace App\Repository;

use App\Entity\Rental;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Customer;
use App\Enum\RentalStatus;
use DateTimeImmutable;

/**
 * @extends ServiceEntityRepository<Rental>
 */
class RentalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Rental::class);
    }

    public function countCompletedByCustomer(Customer $customer): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->join('r.reservation', 'res')
            ->andWhere('res.customer = :customer')
            ->andWhere('r.status = :completed')
            ->setParameter('customer', $customer)
            ->setParameter('completed', RentalStatus::Completed)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findOverdue(\DateTimeImmutable $now): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.reservation', 'res')
            ->andWhere('res.endAt < :now')
            ->andWhere('r.status = :active')
            ->setParameter('now', $now)
            ->setParameter('active', RentalStatus::Active)
            ->getQuery()
            ->getResult();
    }

    public function findByCustomer(Customer $customer): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.reservation', 'res')
            ->andWhere('res.customer = :customer')
            ->setParameter('customer', $customer)
            ->orderBy('r.startedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function sumRevenue(): ?string
    {
        return $this->createQueryBuilder('r')
            ->select('SUM(r.totalPrice)')
            ->andWhere('r.status = :completed')
            ->setParameter('completed', RentalStatus::Completed)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findMostRented(): array
    {
        return $this->createQueryBuilder('r')
            ->select('v.id, v.brand, v.model, v.plate, COUNT(r.id) AS rentalCount')
            ->join('r.reservation', 'res')
            ->join('res.vehicle', 'v')
            ->groupBy('v.id')
            ->orderBy('rentalCount', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function hasActiveRentalForCustomer(Customer $customer): bool
    {
        $count = $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->join('r.reservation', 'res')
            ->andWhere('res.customer = :customer')
            ->andWhere('r.status = :active')
            ->setParameter('customer', $customer)
            ->setParameter('active', RentalStatus::Active)
            ->getQuery()
            ->getSingleScalarResult();
        return $count > 0;
    }
}
