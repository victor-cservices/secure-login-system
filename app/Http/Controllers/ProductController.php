<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertProductRequest;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductRepository $products,
        private readonly ProductService $productService,
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Product::class);

        return view('products.index', [
            'products' => $this->products->paginate(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('products.create', [
            'product' => new Product,
        ]);
    }

    public function store(UpsertProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $this->productService->createProduct($request->toDto());

        return redirect()->route('products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('products.edit', compact('product'));
    }

    public function update(UpsertProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $this->productService->updateProduct($product, $request->toDto());

        return redirect()->route('products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $this->productService->deleteProduct($product);

        return redirect()->route('products.index')->with('status', 'Product deleted.');
    }
}
