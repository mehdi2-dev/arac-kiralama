<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Reservation;
use App\Entity\Rental;
use App\Enum\ReservationStatus;
use App\Enum\RentalStatus;
use App\Enum\VehicleStatus;

class RentalService
{
    public function __construct(
        private ReservationService $reservationService,
        private PriceCalculator $priceCalculator,
        private EntityManagerInterface $entityManager,
    ) {}

    public function start(Reservation $reservation): Rental
    {
        if ($reservation->getStatus() !== ReservationStatus::Pending) {
            throw new \DomainException('Yalnızca beklemedeki rezervasyonlar teslim edilebilir.');
        }

        $now = new \DateTimeImmutable();

        if ($now < $reservation->getStartAt()) {
            throw new \DomainException('Rezervasyon Tarihinden Önce Geldiniz');
        }

        $customer = $reservation->getCustomer();
        $this->reservationService->checkAge($customer, $now);
        $this->reservationService->checkLicense($customer, $now);

        $vehicle = $reservation->getVehicle();
        $days = $this->priceCalculator->countDays($reservation->getStartAt(), $reservation->getEndAt());
        $discountRate = $this->priceCalculator->discountRate($days, 0);

        $rental = new Rental();
        $rental->setReservation($reservation);
        $rental->setStartedAt($now);
        $rental->setStartMileage($vehicle->getMileage());
        $rental->setDailyRate($vehicle->getDailyRate());
        $rental->setDiscountRate($discountRate);
        $rental->setStatus(RentalStatus::Active);

        $reservation->setStatus(ReservationStatus::Converted);
        $vehicle->setStatus(VehicleStatus::InUse);

        $this->entityManager->persist($rental);
        $this->entityManager->flush();

        return $rental;
    }
}
