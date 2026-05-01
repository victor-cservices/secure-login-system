<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ProductPaymentController extends Controller
{
    public function __construct(
        private readonly ProductPaymentService $payments,
    ) {}

    public function store(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'gateway' => ['required', 'string', Rule::in(['paypal', 'stripe', 'gcash'])],
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ]);

        $payment = $this->payments->pay(
            product: $product,
            payer: $request->user(),
            gateway: $validated['gateway'],
            quantity: $validated['quantity'] ?? 1,
        );

        return response()->json([
            'data' => $payment->toArray(),
        ], Response::HTTP_CREATED);
    }
}
