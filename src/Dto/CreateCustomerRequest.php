<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateCustomerRequest
{
    public function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 50)]
        public readonly ?string $fullName = null,

        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^\d{11}$/')]
        public readonly ?string $nationalId = null,

        #[Assert\NotBlank]
        #[Assert\Regex(pattern: '/^05\d{9}$/')]
        public readonly ?string $phone = null,

        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 255)]
        public readonly ?string $email = null,

        #[Assert\NotBlank(normalizer: 'trim')]
        #[Assert\Length(max: 20)]
        public readonly ?string $licenseNumber = null,

        #[Assert\NotBlank]
        #[Assert\Date(message: 'Tarih biçimi YYYY-AA-GG olmalı.')]
        public readonly ?string $birthDate = null,

        #[Assert\NotBlank]
        #[Assert\Date(message: 'Tarih biçimi YYYY-AA-GG olmalı.')]
        public readonly ?string $licenseIssueDate = null,
    ) {}
}
