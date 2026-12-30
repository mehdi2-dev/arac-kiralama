<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class UpdateVehicleRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public readonly ?string $brand = null,

        #[Assert\NotBlank]
        #[Assert\Length(max: 20)]
        public readonly ?string $model = null,

        #[Assert\NotBlank]
        #[Assert\Length(max: 20)]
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
