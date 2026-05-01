<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\ProductPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly ProductPaymentService $payments,
    ) {}

    public function show(): View
    {
        return view('checkout.show', [
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'gateway' => ['required', 'string', Rule::in(['paypal', 'stripe', 'gcash'])],
        ]);

        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $payments = $lines->map(fn (array $line) => $this->payments->pay(
            product: $line['product'],
            payer: $request->user(),
            gateway: $validated['gateway'],
            quantity: $line['quantity'],
        )->toArray());

        $total = $this->cart->total();
        $this->cart->clear();

        return redirect()->route('products.index')->with([
            'status' => 'Checkout completed.',
            'receipt' => [
                'gateway' => $validated['gateway'],
                'total' => $total,
                'payments' => $payments->all(),
            ],
        ]);
    }
}
