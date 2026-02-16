<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService,
        private CustomerRepositoryInterface $customers
    ) {}

    // Create a customer
    public function store(CustomerStoreRequest $request): JsonResponse {
        $customer = $this->customerService->create($request->validated());
        return response()->json($customer, 201);
    }

    public function show(int $id): JsonResponse {
    $customer = $this->customers->find($id);
    if (!$customer) return response()->json(['message' => 'Customer not found'], 404);
    return response()->json($customer);
}


    // View all customers (paginated or full)
    public function index(Request $request): JsonResponse {
        $perPage = (int) $request->query('per_page', 15);
        $data = $this->customers->paginate($perPage);
        return response()->json($data);
    }

    // Update a customer
    public function update(CustomerUpdateRequest $request, int $id): JsonResponse {
        $updated = $this->customerService->update($id, $request->validated());
        if (!$updated) return response()->json(['message' => 'Customer not found'], 404);
        return response()->json($updated);
    }

    // Delete a customer
    public function destroy(int $id): JsonResponse {
        $ok = $this->customerService->delete($id);
        if (!$ok) return response()->json(['message' => 'Customer not found'], 404);
        return response()->json(['message' => 'Customer deleted']);
    }
}
