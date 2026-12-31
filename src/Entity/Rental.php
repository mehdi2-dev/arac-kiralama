<?php

namespace App\Entity;

use App\Enum\RentalStatus;
use App\Repository\RentalRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RentalRepository::class)]
class Rental
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Reservation $reservation = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column]
    private ?int $startMileage = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $dailyRate = null;

    #[ORM\Column]
    private ?int $discountRate = null;

    #[ORM\Column(enumType: RentalStatus::class)]
    private ?RentalStatus $status = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $returnedAt = null;

    #[ORM\Column(nullable: true)]
    private ?int $endMileage = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $lateFee = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $mileageFee = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $totalPrice = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReservation(): ?Reservation
    {
        return $this->reservation;
    }

    public function setReservation(Reservation $reservation): static
    {
        $this->reservation = $reservation;

        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(\DateTimeImmutable $startedAt): static
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getStartMileage(): ?int
    {
        return $this->startMileage;
    }

    public function setStartMileage(int $startMileage): static
    {
        $this->startMileage = $startMileage;

        return $this;
    }

    public function getDailyRate(): ?string
    {
        return $this->dailyRate;
    }

    public function setDailyRate(string $dailyRate): static
    {
        $this->dailyRate = $dailyRate;

        return $this;
    }

    public function getDiscountRate(): ?int
    {
        return $this->discountRate;
    }

    public function setDiscountRate(int $discountRate): static
    {
        $this->discountRate = $discountRate;

        return $this;
    }

    public function getStatus(): ?RentalStatus
    {
        return $this->status;
    }

    public function setStatus(RentalStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getReturnedAt(): ?\DateTimeImmutable
    {
        return $this->returnedAt;
    }

    public function setReturnedAt(?\DateTimeImmutable $returnedAt): static
    {
        $this->returnedAt = $returnedAt;

        return $this;
    }

    public function getEndMileage(): ?int
    {
        return $this->endMileage;
    }

    public function setEndMileage(?int $endMileage): static
    {
        $this->endMileage = $endMileage;

        return $this;
    }

    public function getLateFee(): ?string
    {
        return $this->lateFee;
    }

    public function setLateFee(?string $lateFee): static
    {
        $this->lateFee = $lateFee;

        return $this;
    }

    public function getMileageFee(): ?string
    {
        return $this->mileageFee;
    }

    public function setMileageFee(?string $mileageFee): static
    {
        $this->mileageFee = $mileageFee;

        return $this;
    }

    public function getTotalPrice(): ?string
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(?string $totalPrice): static
    {
        $this->totalPrice = $totalPrice;

        return $this;
    }

    public function toArray(): array
    {
        return
        [
            'id' => $this->id,
            'reservationId' => $this->getReservation()->getId(),
            'vehiclePlate' => $this->getReservation()->getVehicle()->getPlate(),
            'startedAt' => $this->startedAt->format('Y-m-d H:i'),
            'startMileage' => $this->startMileage,
            'dailyRate' => $this->dailyRate,
            'discountRate' => $this->discountRate,
            'status' => $this->status->value,
            'returnedAt' => $this->returnedAt?->format('Y-m-d H:i'),
            'endMileage' => $this->endMileage,
            'lateFee' => $this->lateFee,
            'mileageFee' => $this->mileageFee,
            'totalPrice' => $this->totalPrice,

            ];
    }
}
