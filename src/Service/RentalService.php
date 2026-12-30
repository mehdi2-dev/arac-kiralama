<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Reservation;
use App\Entity\Rental;
use App\Enum\ReservationStatus;
use App\Enum\RentalStatus;
use App\Enum\VehicleStatus;
use App\Repository\RentalRepository;
use Doctrine\DBAL\LockMode;

class RentalService
{
    public function __construct(
        private ReservationService $reservationService,
        private PriceCalculator $priceCalculator,
        private EntityManagerInterface $entityManager,
        private RentalRepository $rentalRepository,
    ) {}
    public function start(Reservation $reservation): Rental
    {
        $this->entityManager->beginTransaction();
        try {
            $this->entityManager->refresh($reservation, LockMode::PESSIMISTIC_WRITE);
            $this->entityManager->refresh($reservation->getVehicle(), LockMode::PESSIMISTIC_WRITE);

            if ($reservation->getStatus() !== ReservationStatus::Pending) {
                throw new \DomainException('Yalnızca beklemedeki rezervasyonlar teslim edilebilir.');
            }

            $now = new \DateTimeImmutable();

            if ($now < $reservation->getStartAt()) {
                throw new \DomainException('Rezervasyon Tarihinden Önce Geldiniz');
            }

            if ($now > $reservation->getEndAt()) {
                throw new \DomainException('Yaptığınız Rezervasyonun Süresi Doldu');
            }

            $customer = $reservation->getCustomer();
            $this->reservationService->checkAge($customer, $now);
            $this->reservationService->checkLicense($customer, $now);

            $vehicle = $reservation->getVehicle();
            if ($vehicle->getStatus() !== VehicleStatus::Available) {
                throw new \DomainException('Araç şu anda müsait değil.');
            }

            $days = $this->priceCalculator->countDays($reservation->getStartAt(), $reservation->getEndAt());
            $discountRate = $this->priceCalculator->discountRate($days, $this->rentalRepository->countCompletedByCustomer($customer));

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

            $this->entityManager->commit();
        } catch (\Throwable $e) {
            $this->entityManager->rollback();
            throw $e;
        }

        return $rental;
    }



    public function finish(Rental $rental, int $endMileage): Rental
    {
        if ($rental->getStatus() !== RentalStatus::Active) {
            throw new \DomainException('Yalnızca aktif kiralamalar iade edilebilir.');
        }

        if ($endMileage < $rental->getStartMileage()) {
            throw new \DomainException('İade km\'si teslim km\'sinden küçük olamaz.');
        }

        $now = new \DateTimeImmutable();
        $reservation = $rental->getReservation();

        $plannedDays = $this->priceCalculator->countDays($reservation->getStartAt(), $reservation->getEndAt());
        $lateDays = $this->priceCalculator->lateDays($reservation->getEndAt(), $now);

        $basePrice = $this->priceCalculator->calculatePrice($rental->getDailyRate(), $plannedDays, $rental->getDiscountRate());
        $lateFee = $this->priceCalculator->lateFee($rental->getDailyRate(), $lateDays);
        $mileageFee = $this->priceCalculator->mileageFee($rental->getStartMileage(), $endMileage, $plannedDays + $lateDays);
        $totalPrice = bcadd(bcadd($basePrice, $lateFee, 2), $mileageFee, 2);

        $rental->setReturnedAt($now);
        $rental->setEndMileage($endMileage);
        $rental->setLateFee($lateFee);
        $rental->setMileageFee($mileageFee);
        $rental->setTotalPrice($totalPrice);
        $rental->setStatus(RentalStatus::Completed);

        $vehicle = $reservation->getVehicle();
        $vehicle->setMileage($endMileage);
        $vehicle->setStatus(VehicleStatus::Available);

        $this->entityManager->flush();

        return $rental;
    }
}
