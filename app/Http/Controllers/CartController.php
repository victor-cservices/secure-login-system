<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
    ) {}

    public function index(): View
    {
        return view('cart.index', $this->viewData());
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ]);

        $this->ensureProductCanBePurchased($product);
        $this->cart->add($product, $validated['quantity'] ?? 1);

        return redirect()->route('cart.index')->with('status', "{$product->name} added to cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $this->cart->update($product, (int) $validated['quantity']);

        return redirect()->route('cart.index')->with('status', 'Cart updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return redirect()->route('cart.index')->with('status', 'Item removed from cart.');
    }

    private function ensureProductCanBePurchased(Product $product): void
    {
        if (! $product->is_active || $product->stock < 1) {
            throw ValidationException::withMessages([
                'product' => 'This product is not available for purchase.',
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(): array
    {
        return [
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
        ];
    }
}
