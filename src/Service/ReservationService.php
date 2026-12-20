<?php

namespace App\Service;

use App\Repository\ReservationRepository;
use App\Entity\Customer;
use App\Entity\Vehicle;

class ReservationService
{
    public function __construct(
        private ReservationRepository $reservationRepository,
    ) {}

    private function checkAge(Customer $customer, \DateTimeImmutable $startAt): void
    {
        $minimumAgeDate = $customer->getBirthDate()->modify('+21 years');

        if ($minimumAgeDate > $startAt) {
            throw new \DomainException('Müşteri en az 21 yaşında olmalıdır.');
        }
    }

    private function checkLicense(Customer $customer, \DateTimeImmutable $startAt): void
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
    }
}
