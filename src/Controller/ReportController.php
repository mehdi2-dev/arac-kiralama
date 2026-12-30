<?php

namespace App\Controller;

use App\Repository\RentalRepository;
use App\Repository\VehicleRepository;
use App\Enum\RentalStatus;
use App\Enum\VehicleStatus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ReservationRepository;

class ReportController extends AbstractController
{
    #[Route('/reports/active-rentals', name: 'active_rentals', methods: ['GET'])]
    public function activeRentals(RentalRepository $rentalRepository): JsonResponse
    {
        $rentals = $rentalRepository->findBy(['status' => RentalStatus::Active]);
        $data = [];
        foreach ($rentals as $rental) {
            $data[] = $rental->toArray();
        }
        return $this->json($data);
    }

    #[Route('/reports/available-vehicles', name: 'available_vehicles', methods: ['GET'])]
    public function availableVehicles(VehicleRepository $vehicleRepository, ReservationRepository $reservationRepository): JsonResponse
    {
        $now = new \DateTimeImmutable();
        $vehicles = $vehicleRepository->findBy(['status' => VehicleStatus::Available]);
        $data = [];
        foreach ($vehicles as $vehicle) {
            if ($reservationRepository->hasOverlap($vehicle, $now, $now)) {
                continue;
            }
            $data[] = $vehicle->toArray();
        }
        return $this->json($data);
    }

    #[Route('/reports/overdue-rentals', name: 'overdue_rentals', methods: ['GET'])]
    public function overdueRentals(RentalRepository $rentalRepository): JsonResponse
    {
        $rentals = $rentalRepository->findOverdue(new \DateTimeImmutable());
        $data = [];
        foreach ($rentals as $rental) {
            $data[] = $rental->toArray();
        }
        return $this->json($data);
    }

    #[Route('/reports/revenue', name: 'revenue', methods: ['GET'])]
    public function revenue(RentalRepository $rentalRepository): JsonResponse
    {
        $total = $rentalRepository->sumRevenue() ?? '0.00';
        return $this->json(['totalRevenue' => $total]);
    }

    #[Route('/reports/most-rented-vehicles', name: 'most_rented_vehicles', methods: ['GET'])]
    public function mostRentedVehicles(RentalRepository $rentalRepository): JsonResponse
    {
        return $this->json($rentalRepository->findMostRented());
    }
}
