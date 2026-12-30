<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class ReturnRentalRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\PositiveOrZero]
        #[Assert\LessThanOrEqual(2000000)]
        public readonly ?int $endMileage = null,
    ) {}
}
