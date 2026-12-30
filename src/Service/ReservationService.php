<?php

namespace App\Service;

use App\Repository\ReservationRepository;
use App\Entity\Customer;
use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Reservation;
use App\Enum\ReservationStatus;
use App\Enum\VehicleStatus;
use App\Repository\RentalRepository;
use App\Repository\VehicleRepository;
use Doctrine\DBAL\LockMode;

class ReservationService
{
    public function __construct(
        private ReservationRepository $reservationRepository,
        private PriceCalculator    $priceCalculator,
        private EntityManagerInterface $entityManager,
        private RentalRepository $rentalRepository,
        private VehicleRepository $vehicleRepository,
    ) {}
    public function create(Vehicle $vehicle, Customer $customer, \DateTimeImmutable $startAt, \DateTimeImmutable $endAt): Reservation
    {
        $this->checkDates($startAt, $endAt);
        $this->checkVehicleStatus($vehicle);
        $this->checkAge($customer, $startAt);
        $this->checkLicense($customer, $startAt);

        $this->entityManager->beginTransaction();
        try {
            $this->entityManager->lock($vehicle, LockMode::PESSIMISTIC_WRITE);
            $this->checkOverlap($vehicle, $startAt, $endAt);

            $days = $this->priceCalculator->countDays($startAt, $endAt);
            $discountRate = $this->priceCalculator->discountRate($days, $this->rentalRepository->countCompletedByCustomer($customer));

            $price = $this->priceCalculator->calculatePrice($vehicle->getDailyRate(), $days, $discountRate);
            $reservation = new Reservation();
            $reservation->setVehicle($vehicle);
            $reservation->setCustomer($customer);
            $reservation->setStartAt($startAt);
            $reservation->setEndAt($endAt);
            $reservation->setEstimatedPrice($price);
            $reservation->setStatus(ReservationStatus::Pending);
            $reservation->setCreatedAt(new \DateTimeImmutable());
            $this->entityManager->persist($reservation);
            $this->entityManager->flush();
            $this->entityManager->commit();
        } catch (\Throwable $e) {
            $this->entityManager->rollback();
            throw $e;
        }

        return $reservation;
    }
    public function checkAge(Customer $customer, \DateTimeImmutable $startAt): void
    {
        $minimumAgeDate = $customer->getBirthDate()->modify('+21 years');

        if ($minimumAgeDate > $startAt) {
            throw new \DomainException('Müşteri en az 21 yaşında olmalıdır.');
        }
    }

    public function checkLicense(Customer $customer, \DateTimeImmutable $startAt): void
    {
        $minimumLicenseIssueDate = $customer->getLicenseIssueDate()->modify('+2 years');

        if ($minimumLicenseIssueDate > $startAt) {
            throw new \DomainException('Ehliyet en az 2 yıllık olmalıdır.');
        }
    }

    private function checkOverlap(Vehicle $vehicle, \DateTimeImmutable $startAt, \DateTimeImmutable $endAt): void
    {
        if ($this->reservationRepository->hasOverlap($vehicle, $startAt, $endAt)) {
            throw new \DomainException('Bu Tarihlerde Bu Araç Müsait Değil');
        }
    }
    private function checkDates(\DateTimeImmutable $startAt, \DateTimeImmutable $endAt): void
    {
        if ($endAt <= $startAt) {
            throw new \DomainException('Rezervasyon Bitiş Tarihi Başlangıçtan Sonra Olmalı');
        }

        if ($startAt < new \DateTimeImmutable()) {
            throw new \DomainException('Rezervasyon Başlangıcı Geçmiş Tarihli Olamaz');
        }

        if ($endAt > $startAt->modify('+90 days')) {
            throw new \DomainException('Rezervasyon En Fazla 90 Gün Yapılabilir');
        }
    }
    private function checkVehicleStatus(Vehicle $vehicle): void
    {
        if ($vehicle->getStatus() === VehicleStatus::Maintenance) {
            throw new \DomainException('Araç Bakımda');
        }
    }
    public function cancel(Reservation $reservation): Reservation
    {
        if ($reservation->getStatus() !== ReservationStatus::Pending) {
            throw new \DomainException('Yalnızca beklemedeki rezervasyonlar iptal edilebilir');
        }

        $secondsLeft = $reservation->getStartAt()->getTimestamp() - (new \DateTimeImmutable())->getTimestamp();

        if ($secondsLeft > 24 * 3600) {
            $fee = '0.00';
        } else {
            $fee = $reservation->getVehicle()->getDailyRate();
        }

        $reservation->setStatus(ReservationStatus::Cancelled);
        $reservation->setCancellationFee($fee);
        $this->entityManager->flush();

        return $reservation;
    }

    public function findAvailableVehicles(\DateTimeImmutable $startAt, \DateTimeImmutable $endAt): array
    {
        $this->checkDates($startAt, $endAt);

        $available = [];
        foreach ($this->vehicleRepository->findAll() as $vehicle) {
            if ($vehicle->getStatus() === VehicleStatus::Maintenance) {
                continue;
            }
            if ($this->reservationRepository->hasOverlap($vehicle, $startAt, $endAt)) {
                continue;
            }
            $available[] = $vehicle;
        }
        return $available;
    }
}
