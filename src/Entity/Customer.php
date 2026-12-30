<?php

namespace App\Entity;

use App\Repository\CustomerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: CustomerRepository::class)]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $fullName = null;

    #[ORM\Column(length: 11, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^\d{11}$/')]
    private ?string $nationalId = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^05\d{9}$/')]
    private ?string $phone = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 20)]
    private ?string $licenseNumber = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotBlank]
    #[Assert\LessThan('today')]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotBlank]
    #[Assert\LessThanOrEqual('today')]
    #[Assert\GreaterThan(propertyPath: 'birthDate')]
    private ?\DateTimeImmutable $licenseIssueDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getNationalId(): ?string
    {
        return $this->nationalId;
    }

    public function setNationalId(?string $nationalId): static
    {
        $this->nationalId = $nationalId;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        if ($email !== null) {
            $this->email = strtolower(trim($email));
        } else {
            $this->email = null;
        }

        return $this;
    }

    public function getLicenseNumber(): ?string
    {
        return $this->licenseNumber;
    }

    public function setLicenseNumber(?string $licenseNumber): static
    {
        $this->licenseNumber = $licenseNumber;

        return $this;
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getLicenseIssueDate(): ?\DateTimeImmutable
    {
        return $this->licenseIssueDate;
    }

    public function setLicenseIssueDate(?\DateTimeImmutable $licenseIssueDate): static
    {
        $this->licenseIssueDate = $licenseIssueDate;

        return $this;
    }

    public function toArray(): array
    {
        return
            [
                'id' => $this->id,
                'fullName' => $this->fullName,
                'nationalId' => $this->nationalId,
                'phone' => $this->phone,
                'email' => $this->email,
                'licenseNumber' => $this->licenseNumber,
                'birthDate' => $this->birthDate->format('Y-m-d'),
                'licenseIssueDate' => $this->licenseIssueDate->format('Y-m-d'),
            ];
    }

    #[Assert\Callback]
    public function validateLicenseAge(ExecutionContextInterface $context): void
    {
        if ($this->birthDate === null || $this->licenseIssueDate === null) {
            return;
        }

        $minimumDate = $this->birthDate->modify('+18 years');

        if ($this->licenseIssueDate < $minimumDate) {
            $context->buildViolation('Ehliyet en erken 18 yaşında alınabilir.')
                ->atPath('licenseIssueDate')
                ->addViolation();
        }
    }

        #[Assert\Callback]
    public function validateNationalId(ExecutionContextInterface $context): void
    {
        if ($this->nationalId === null || !preg_match('/^\d{11}$/', $this->nationalId)) {
            return;
        }

        $d = array_map('intval', str_split($this->nationalId));

        $odd = $d[0] + $d[2] + $d[4] + $d[6] + $d[8];
        $even = $d[1] + $d[3] + $d[5] + $d[7];
        $tenth = (($odd * 7 - $even) % 10 + 10) % 10;
        $eleventh = array_sum(array_slice($d, 0, 10)) % 10;

        if ($d[0] === 0 || $d[9] !== $tenth || $d[10] !== $eleventh) {
            $context->buildViolation('Geçersiz TC kimlik numarası.')
                ->atPath('nationalId')
                ->addViolation();
        }
    }
}
