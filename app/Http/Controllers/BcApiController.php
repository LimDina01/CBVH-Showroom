<?php

namespace App\Http\Controllers;

use App\Services\BusinessCentralService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class BcApiController extends Controller
{
    public function __construct(protected BusinessCentralService $bc)
    {
    }

    /**
     * Exact item lookup for QR / Barcode scan.
     */
    public function findItem(Request $request): JsonResponse
    {
        $code = trim((string) $request->query('code', ''));
        if ($code === '') {
            return response()->json(['message' => 'Item code is required.'], 422);
        }

        try {
            $item = $this->bc->findItem($code);
            if (!$item) {
                return response()->json(['message' => "Item '{$code}' not found in Business Central."], 404);
            }

            return response()->json(['item' => $item]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }
    }

    /**
     * Live item search in Business Central.
     */
    public function searchItems(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['items' => []]);
        }

        try {
            $items = $this->bc->searchItems($q, 15);
            return response()->json(['items' => $items]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }
    }

    /**
     * Live customer search in Business Central.
     */
    public function searchCustomers(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['customers' => []]);
        }

        try {
            $customers = $this->bc->searchCustomers($q, 15);
            return response()->json(['customers' => $customers]);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }
    }

    /**
     * Quick-create a new customer in Business Central.
     */
    public function createCustomer(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        try {
            $customer = $this->bc->createCustomer($data['name'], $data['phone'] ?? null);
            return response()->json([
                'message' => "Created BC Customer {$customer['customer_no']} ({$customer['name']}).",
                'customer' => $customer,
            ], 201);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
