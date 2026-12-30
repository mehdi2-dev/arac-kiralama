<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\VehicleRepository;
use App\Repository\CustomerRepository;
use App\Repository\ReservationRepository;
use App\Service\ReservationService;
use App\Dto\CreateReservationRequest;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

final class ReservationController extends AbstractController
{
    #[Route('/reservations', name: 'reservation_list', methods: ['GET'])]
    public function list(ReservationRepository $reservationRepository): JsonResponse
    {
        $reservations = $reservationRepository->findAll();
        $data = [];
        foreach ($reservations as $reservation) {
            $data[] = $reservation->toArray();
        }
        return $this->json($data);
    }

    #[Route('/reservations/{id}', name: 'reservation_show', methods: ['GET'])]
    public function show(int $id, ReservationRepository $reservationRepository): JsonResponse
    {
        $reservation = $reservationRepository->find($id);
        if ($reservation === null) {
            return $this->json(['error' => 'Rezervasyon bulunamadı'], 404);
        }
        return $this->json($reservation->toArray());
    }
    #[Route('/reservations', name: 'reservation_create', methods: ['POST'])]
    public function create(#[MapRequestPayload] CreateReservationRequest $dto, VehicleRepository $vehicleRepository, CustomerRepository $customerRepository, ReservationService $reservationService): JsonResponse
    {
        $vehicle = $vehicleRepository->find($dto->vehicleId);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }

        $customer = $customerRepository->find($dto->customerId);
        if ($customer === null) {
            return $this->json(['error' => 'Müşteri bulunamadı'], 404);
        }
        try {
            $reservation = $reservationService->create(
                $vehicle,
                $customer,
                new \DateTimeImmutable($dto->startAt),
                new \DateTimeImmutable($dto->endAt),
            );
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
        return $this->json($reservation->toArray(), 201);
    }
    #[Route('/reservations/{id}/cancel', name: 'reservation_cancel', methods: ['POST'])]
    public function cancel(int $id, ReservationRepository $reservationRepository, ReservationService $reservationService): JsonResponse
    {
        $reservation = $reservationRepository->find($id);
        if ($reservation === null) {
            return $this->json(['error' => 'Rezervasyon bulunamadı'], 404);
        }
        try {
            $reservationService->cancel($reservation);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
        return $this->json($reservation->toArray());
    }
}
