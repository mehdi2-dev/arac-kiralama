<?php

namespace App\Controller;

use App\Entity\Customer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\VehicleRepository;
use App\Repository\CustomerRepository;
use App\Service\ReservationService;

final class ReservationController extends AbstractController
{
    #[Route('/reservations', name: 'reservation_create', methods: ['POST'])]
    public function create(Request $request, VehicleRepository $vehicleRepository, CustomerRepository $customerRepository, ReservationService $reservationService): JsonResponse
    {
        $data = $request->toArray();

        $vehicle = $vehicleRepository->find($data['vehicleId'] ?? 0);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }

        $customer = $customerRepository->find($data['customerId'] ?? 0);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        if (!isset($data['startAt'], $data['endAt'])) {
            return $this->json(['error' => 'Başlangıç ve bitiş tarihi zorunludur'], 422);
        }
        try {
            $reservation = $reservationService->create(
                $vehicle,
                $customer,
                new \DateTimeImmutable($data['startAt']),
                new \DateTimeImmutable($data['endAt']),
            );
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
        return $this->json($reservation->toArray(), 201);
    }
}
