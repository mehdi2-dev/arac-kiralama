<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Customer;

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
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = $request->toArray();
        $customer = new Customer();
        $customer->setFullName($data['fullName']);
        $customer->setNationalId($data['nationalId']);
        $customer->setPhone($data['phone']);
        $customer->setEmail($data['email']);
        $customer->setLicenseNumber($data['licenseNumber']);
        $customer->setBirthDate(new \DateTimeImmutable($data['birthDate']));
        $customer->setLicenseIssueDate(new \DateTimeImmutable($data['licenseIssueDate']));
        $entityManager->persist($customer);
        $entityManager->flush();

        return $this->json($customer->toArray(), 201);
    }

    #[Route('/customers/{id}', name: 'customer_update', methods: ['PUT'])]
    public function update(int $id, Request $request, CustomerRepository $customerRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $customer = $customerRepository->find($id);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        $data = $request->toArray();
        $customer->setFullName($data['fullName']);
        $customer->setNationalId($data['nationalId']);
        $customer->setPhone($data['phone']);
        $customer->setEmail($data['email']);
        $customer->setLicenseNumber($data['licenseNumber']);
        $customer->setBirthDate(new \DateTimeImmutable($data['birthDate']));
        $customer->setLicenseIssueDate(new \DateTimeImmutable($data['licenseIssueDate']));
        $entityManager->flush();
        return $this->json($customer->toArray(), 200);
    }

    #[Route('/customers/{id}', name: 'customer_delete', methods: ['DELETE'])]
    public function delete(int $id, CustomerRepository $customerRepository, EntityManagerInterface $entityManager): JsonResponse
    {

        $customer = $customerRepository->find($id);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        $entityManager->remove($customer);
        $entityManager->flush();
        return $this->json(null, 204);
    }
}


