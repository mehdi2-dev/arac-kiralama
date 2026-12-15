<?php

namespace App\Controller;

use App\Repository\VehicleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Vehicle;
use App\Enum\VehicleStatus;

final class VehicleController extends AbstractController
{
    #[Route('/vehicles', name: 'vehicle_list', methods: ['GET'])]
    public function list(VehicleRepository $vehicleRepository): JsonResponse
    {
        $vehicles = $vehicleRepository->findAll();
        $data = [];
        foreach ($vehicles as $vehicle) {
            $data[] = $vehicle->toArray();
        }
        return $this->json($data);
    }

    #[Route('/vehicles/{id}', name: 'vehicle_show', methods: ['GET'])]
    public function show(int $id, VehicleRepository $vehicleRepository): JsonResponse
    {
        $vehicle = $vehicleRepository->find($id);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }
        return $this->json($vehicle->toArray());
    }

    #[Route('/vehicles', name: 'vehicle_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = $request->toArray();
        $vehicle = new Vehicle();
        $vehicle->setBrand($data['brand']);
        $vehicle->setModel($data['model']);
        $vehicle->setPlate($data['plate']);
        $vehicle->setModelYear($data['modelYear']);
        $vehicle->setMileage($data['mileage']);
        $vehicle->setDailyRate($data['dailyRate']);
        $vehicle->setStatus(VehicleStatus::Available);
        $entityManager->persist($vehicle);
        $entityManager->flush();

        return $this->json($vehicle->toArray(), 201);
    }

    #[Route('/vehicles/{id}', name: 'vehicle_update', methods: ['PUT'])]
    public function update(int $id, Request $request, VehicleRepository $vehicleRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $vehicle = $vehicleRepository->find($id);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }
        $data = $request->toArray();
        $vehicle->setBrand($data['brand']);
        $vehicle->setModel($data['model']);
        $vehicle->setPlate($data['plate']);
        $vehicle->setModelYear($data['modelYear']);
        $vehicle->setMileage($data['mileage']);
        $vehicle->setDailyRate($data['dailyRate']);
        $entityManager->flush();
        return $this->json($vehicle->toArray(), 200);
    }

    #[Route('/vehicles/{id}', name: 'vehicle_delete', methods: ['DELETE'])]
    public function delete(int $id, VehicleRepository $vehicleRepository, EntityManagerInterface $entityManager): JsonResponse
    {

        $vehicle = $vehicleRepository->find($id);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }
        $entityManager->remove($vehicle);
        $entityManager->flush();
        return $this->json(null, 204);
    }
}
