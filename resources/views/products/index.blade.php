@extends('layouts.app')

@section('content')
    @php
        $props = [
            'products' => $products->getCollection()->map(fn ($product) => [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'description' => $product->description,
                'image_url' => $product->image_path ? asset('storage/'.$product->image_path) : null,
                'price' => number_format((float) $product->price, 2),
                'stock' => $product->stock,
                'is_active' => $product->is_active,
                'updated_at' => $product->updated_at->format('M d, Y'),
                'edit_url' => route('products.edit', $product),
                'delete_url' => route('products.destroy', $product),
                'cart_url' => route('cart.store', $product),
            ])->values(),
            'links' => $products->linkCollection(),
            'createUrl' => route('products.create'),
            'cartUrl' => route('cart.index'),
            'csrf' => csrf_token(),
        ];
    @endphp

    <div
        data-vue-component="ProductIndex"
        data-props='@json($props)'
    ></div>
@endsection
