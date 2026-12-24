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
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use App\Service\ReservationService;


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

    #[Route('/vehicles/{id}', name: 'vehicle_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id, VehicleRepository $vehicleRepository): JsonResponse
    {
        $vehicle = $vehicleRepository->find($id);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }
        return $this->json($vehicle->toArray());
    }

    #[Route('/vehicles', name: 'vehicle_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager, ValidatorInterface $validator): JsonResponse
    {
        $data = $request->toArray();
        $vehicle = new Vehicle();
        $vehicle->setBrand($data['brand'] ?? null);
        $vehicle->setModel($data['model'] ?? null);
        $vehicle->setPlate($data['plate'] ?? null);
        $vehicle->setModelYear($data['modelYear'] ?? null);
        $vehicle->setMileage($data['mileage'] ?? null);
        $vehicle->setDailyRate($data['dailyRate'] ?? null);
        $vehicle->setStatus(VehicleStatus::Available);
        $errors = $validator->validate($vehicle);
        if (count($errors) > 0) {
            $messages = [];
            foreach ($errors as $error) {
                $messages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $messages], 422);
        }
        $entityManager->persist($vehicle);
        try {
            $entityManager->flush();
        } catch (UniqueConstraintViolationException $e) {
            return $this->json(['error' => 'Bu plaka ile kayıtlı bir araç zaten var'], 409);
        }
        return $this->json($vehicle->toArray(), 201);
    }

    #[Route('/vehicles/{id}', name: 'vehicle_update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(int $id, Request $request, VehicleRepository $vehicleRepository, EntityManagerInterface $entityManager, ValidatorInterface $validator): JsonResponse
    {
        $vehicle = $vehicleRepository->find($id);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }
        if ($vehicle->getStatus() === VehicleStatus::InUse) {
            return $this->json(['error' => 'Aktif kiralaması olan araç güncellenemez'], 409);
        }
        $data = $request->toArray();
        $vehicle->setBrand($data['brand'] ?? null);
        $vehicle->setModel($data['model'] ?? null);
        $vehicle->setPlate($data['plate'] ?? null);
        $vehicle->setModelYear($data['modelYear'] ?? null);
        $vehicle->setMileage($data['mileage'] ?? null);
        $vehicle->setDailyRate($data['dailyRate'] ?? null);
        $errors = $validator->validate($vehicle);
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
            return $this->json(['error' => 'Bu plaka ile kayıtlı bir araç zaten var'], 409);
        }
        return $this->json($vehicle->toArray(), 200);
    }

    #[Route('/vehicles/{id}', name: 'vehicle_delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id, VehicleRepository $vehicleRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $vehicle = $vehicleRepository->find($id);
        if ($vehicle === null) {
            return $this->json(['error' => 'Araç bulunamadı'], 404);
        }
        if ($vehicle->getStatus() === VehicleStatus::InUse) {
            return $this->json(['error' => 'Aktif kiralaması olan araç silinemez'], 409);
        }

        try {
            $entityManager->remove($vehicle);
            $entityManager->flush();
        } catch (ForeignKeyConstraintViolationException $e) {
            return $this->json(['error' => 'Rezervasyon geçmişi olan araç silinemez'], 409);
        }

        return $this->json(null, 204);
    }

    #[Route('/vehicles/availability', name: 'vehicle_availability', methods: ['GET'])]
    public function availability(Request $request, ReservationService $reservationService): JsonResponse
    {
        $startAt = $request->query->get('startAt');
        $endAt = $request->query->get('endAt');
        if ($startAt === null || $endAt === null) {
            return $this->json(['error' => 'Başlangıç ve bitiş tarihi zorunludur'], 422);
        }

        try {
            $vehicles = $reservationService->findAvailableVehicles(new \DateTimeImmutable($startAt), new \DateTimeImmutable($endAt));
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        } catch (\DateMalformedStringException $e) {
            return $this->json(['error' => 'Geçersiz tarih formatı'], 422);
        }
        $data = [];
        foreach ($vehicles as $vehicle) {
            $data[] = $vehicle->toArray();
        }
        return $this->json($data);
    }
}
