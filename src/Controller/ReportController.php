<?php

namespace App\Controller;

use App\Repository\RentalRepository;
use App\Repository\VehicleRepository;
use App\Enum\RentalStatus;
use App\Enum\VehicleStatus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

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

    #[Route('/reports/available-vehicles', name: 'available_vehicle', methods: ['GET'])]
    public function availableVehicles(VehicleRepository $vehicleRepository): JsonResponse
    {
        $vehicles = $vehicleRepository->findBy(['status' => VehicleStatus::Available]);
        $data = [];
        foreach ($vehicles as $vehicle) {
            $data[] = $vehicle->toArray();
        }
        return $this->json($data);
    }
}
