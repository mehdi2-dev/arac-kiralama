<?php

namespace App\Controller;

use App\Service\RentalService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ReservationRepository;
use App\Repository\RentalRepository;
use Symfony\Component\HttpFoundation\Request;

final class RentalController extends AbstractController
{
    #[Route('/reservations/{id}/start', name: 'rental_start', methods: ['POST'])]
    public function start(int $id, ReservationRepository $reservationRepository, RentalService $rentalService): JsonResponse
    {
        $reservation = $reservationRepository->find($id);
        if ($reservation === null) {
            return $this->json(['error' => 'Rezervasyon bulunamadı'], 404);
        }
        try {
            $rental = $rentalService->start($reservation);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
        return $this->json($rental->toArray(), 201);
    }
    
    #[Route('/rentals/{id}/return', name: 'rental_return', methods: ['POST'])]
    public function finish(int $id, Request $request, RentalRepository $rentalRepository, RentalService $rentalService): JsonResponse
    {
        $rental = $rentalRepository->find($id);
        if ($rental === null) {
            return $this->json(['error' => 'Kiralama bulunamadı'], 404);
        }

        $data = $request->toArray();
        if (!isset($data['endMileage'])) {
            return $this->json(['error' => 'İade km\'si zorunludur'], 422);
        }

        try {
            $rentalService->finish($rental, (int) $data['endMileage']);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        return $this->json($rental->toArray());
    }
}
