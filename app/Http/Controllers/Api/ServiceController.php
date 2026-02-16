<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceStoreRequest;
use App\Http\Requests\ServiceUpdateRequest;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Services\ServiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(
        private ServiceService $serviceService,
        private ServiceRepositoryInterface $services
    ) {}

    // Create a service for a customer
    public function store(ServiceStoreRequest $request): JsonResponse {
        $service = $this->serviceService->create($request->validated());
        return response()->json($service, 201);
    }

    // View all services
    public function index(Request $request): JsonResponse {
        $perPage = (int) $request->query('per_page', 15);
        return response()->json($this->services->paginate($perPage));
    }

    // View services of a customer
    public function byCustomer(int $customerId): JsonResponse {
        return response()->json($this->services->byCustomer($customerId));
    }

    // View a service
    public function show(int $id): JsonResponse {
        $service = $this->services->find($id);
        if (!$service) return response()->json(['message' => 'Service not found'], 404);
        return response()->json($service);
    }

    // Update a service
    public function update(ServiceUpdateRequest $request, int $id): JsonResponse {
        $updated = $this->serviceService->update($id, $request->validated());
        if (!$updated) return response()->json(['message' => 'Service not found'], 404);
        return response()->json($updated);
    }

    // Delete a service
    public function destroy(int $id): JsonResponse {
        $ok = $this->serviceService->delete($id);
        if (!$ok) return response()->json(['message' => 'Service not found'], 404);
        return response()->json(['message' => 'Service deleted']);
    }
}
