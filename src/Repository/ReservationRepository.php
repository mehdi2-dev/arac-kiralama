<?php

namespace App\Repository;
use App\Entity\Vehicle;
use App\Enum\ReservationStatus;
use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }
    public function hasOverlap(Vehicle $vehicle, \DateTimeImmutable $startAt, \DateTimeImmutable $endAt): bool
    {
        $bufferedStart = $startAt ->modify('-2 hours');
        $bufferedEnd = $endAt->modify('+2 hours');
        $count = $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->andWhere('r.vehicle = :vehicle')            
            ->andWhere('r.status != :cancelled')           
            ->andWhere('r.endAt	> :bufferedStart')            
            ->andWhere('r.startAt < :bufferedEnd')            
            ->setParameter('vehicle', $vehicle)
            ->setParameter('cancelled', ReservationStatus::Cancelled)
            ->setParameter('bufferedStart', $bufferedStart)
            ->setParameter('bufferedEnd', $bufferedEnd)
            -> getQuery()
            ->getSingleScalarResult();
        return $count > 0;
    }
}
