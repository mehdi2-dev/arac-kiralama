<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Customer;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use App\Repository\RentalRepository;

final class CustomerController extends AbstractController
{

    #[Route('/customers', name: 'customer_list', methods: ['GET'])]
    public function list(CustomerRepository $customerRepository): JsonResponse
    {
        $customers = $customerRepository->findAll();
        $data = [];
        foreach ($customers as $customer) {
            $data[] = $customer->toArray();
        }
        return $this->json($data);
    }

    #[Route('/customers/{id}', name: 'customer_show', methods: ['GET'])]
    public function show(int $id, CustomerRepository $customerRepository): JsonResponse
    {
        $customer = $customerRepository->find($id);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        return $this->json($customer->toArray());
    }

    #[Route('/customers', name: 'customer_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager, ValidatorInterface $validator): JsonResponse
    {
        $data = $request->toArray();
        $customer = new Customer();
        $customer->setFullName($data['fullName'] ?? null);
        $customer->setNationalId($data['nationalId'] ?? null);
        $customer->setPhone($data['phone'] ?? null);
        $customer->setEmail($data['email'] ?? null);
        $customer->setLicenseNumber($data['licenseNumber'] ?? null);
        try {
            $customer->setBirthDate(isset($data['birthDate']) ? new \DateTimeImmutable($data['birthDate']) : null);
            $customer->setLicenseIssueDate(isset($data['licenseIssueDate']) ? new \DateTimeImmutable($data['licenseIssueDate']) : null);
        } catch (\DateMalformedStringException $e) {
            return $this->json(['error' => 'Geçersiz tarih formatı'], 422);
        }
        $errors = $validator->validate($customer);
        if (count($errors) > 0) {
            $messages = [];
            foreach ($errors as $error) {
                $messages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $messages], 422);
        }
        $entityManager->persist($customer);
        try {
            $entityManager->flush();
        } catch (UniqueConstraintViolationException $e) {
            return $this->json(['error' => 'Bu TC, e-posta veya ehliyet numarası ile kayıtlı bir müşteri zaten var'], 409);
        }

        return $this->json($customer->toArray(), 201);
    }

    #[Route('/customers/{id}', name: 'customer_update', methods: ['PUT'])]
    public function update(int $id, Request $request, CustomerRepository $customerRepository, EntityManagerInterface $entityManager, ValidatorInterface $validator, RentalRepository $rentalRepository): JsonResponse
    {
        $customer = $customerRepository->find($id);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        if ($rentalRepository->hasActiveRentalForCustomer($customer)) {
            return $this->json(['error' => 'Aktif kiralaması olan müşteri güncellenemez'], 409);
        }
        $data = $request->toArray();
        $customer->setFullName($data['fullName'] ?? null);
        $customer->setNationalId($data['nationalId'] ?? null);
        $customer->setPhone($data['phone'] ?? null);
        $customer->setEmail($data['email'] ?? null);
        $customer->setLicenseNumber($data['licenseNumber'] ?? null);
        try {
            $customer->setBirthDate(isset($data['birthDate']) ? new \DateTimeImmutable($data['birthDate']) : null);
            $customer->setLicenseIssueDate(isset($data['licenseIssueDate']) ? new \DateTimeImmutable($data['licenseIssueDate']) : null);
        } catch (\DateMalformedStringException $e) {
            return $this->json(['error' => 'Geçersiz tarih formatı'], 422);
        }
        $errors = $validator->validate($customer);
        if (count($errors) > 0) {
            $messages = [];
            foreach ($errors as $error) {
                $messages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $messages], 422);
        }
        try {
            $entityManager->flush();
        } catch (UniqueConstraintViolationException $e) {
            return $this->json(['error' => 'Bu TC, e-posta veya ehliyet numarası ile kayıtlı bir müşteri zaten var'], 409);
        }
        return $this->json($customer->toArray(), 200);
    }

    #[Route('/customers/{id}', name: 'customer_delete', methods: ['DELETE'])]
    public function delete(int $id, CustomerRepository $customerRepository, EntityManagerInterface $entityManager): JsonResponse
    {

        $customer = $customerRepository->find($id);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        try {
            $entityManager->remove($customer);
            $entityManager->flush();
        } catch (ForeignKeyConstraintViolationException $e) {
            return $this->json(['error' => 'Rezervasyon geçmişi olan müşteri silinemez'], 409);
        }

        return $this->json(null, 204);
    }

    #[Route('/customers/{id}/rentals', name: 'customer_rentals', methods: ['GET'])]
    public function rentals(int $id, CustomerRepository $customerRepository, RentalRepository $rentalRepository): JsonResponse
    {
        $customer = $customerRepository->find($id);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        $rentals = $rentalRepository->findByCustomer($customer);
        $data = [];
        foreach ($rentals as $rental) {
            $data[] = $rental->toArray();
        }
        return $this->json($data);
    }
}
