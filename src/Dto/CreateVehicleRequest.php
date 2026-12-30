<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateVehicleRequest
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 255)]
        public readonly ?string $brand = null,

        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 20)]
        public readonly ?string $model = null,

        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 20)]
        #[Assert\Regex(pattern: '/^(0[1-9]|[1-7][0-9]|8[01]) ?[A-Z]{1,3} ?\d{2,4}$/i', message: 'Geçersiz plaka. Örnek: 34 ABC 123')]
        public readonly ?string $plate = null,

        #[Assert\NotBlank]
        #[Assert\Range(min: 2010, max: 2027)]
        public readonly ?int $modelYear = null,

        #[Assert\NotBlank]
        #[Assert\PositiveOrZero]
        #[Assert\LessThanOrEqual(2000000)]
        public readonly ?int $mileage = null,

        #[Assert\NotBlank]
        #[Assert\Positive]
        #[Assert\Regex(pattern: '/^\d{1,8}(\.\d{1,2})?$/', message: 'Günlük ücret en fazla 2 ondalıklı bir sayı olmalı.')]
        public readonly ?string $dailyRate = null,
    ) {}
}
