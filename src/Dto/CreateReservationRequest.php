<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateReservationRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Positive]
        #[Assert\LessThanOrEqual(2147483647)]
        public readonly ?int $vehicleId = null,

        #[Assert\NotBlank]
        #[Assert\Positive]
        #[Assert\LessThanOrEqual(2147483647)]
        public readonly ?int $customerId = null,

        #[Assert\NotBlank]
        #[Assert\DateTime(format: 'Y-m-d H:i', message: 'Tarih biçimi YYYY-AA-GG SS:DD olmalı.')]
        public readonly ?string $startAt = null,

        #[Assert\NotBlank]
        #[Assert\DateTime(format: 'Y-m-d H:i', message: 'Tarih biçimi YYYY-AA-GG SS:DD olmalı.')]
        public readonly ?string $endAt = null,
    ) {}
}
