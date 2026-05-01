@extends('layouts.app')

@section('content')
    @php
        $props = [
            'action' => route('products.update', $product),
            'method' => 'PUT',
            'submit' => 'Save changes',
            'csrf' => csrf_token(),
            'product' => [
                'sku' => old('sku', $product->sku),
                'name' => old('name', $product->name),
                'description' => old('description', $product->description),
                'image_url' => $product->image_path ? asset('storage/'.$product->image_path) : null,
                'price' => old('price', $product->price),
                'stock' => old('stock', $product->stock),
                'is_active' => old('is_active', $product->is_active),
            ],
            'cancelUrl' => route('products.index'),
        ];
    @endphp

    <section class="panel">
        <div class="page-head">
            <div>
                <h1>Edit product</h1>
                <p class="muted">Maintain product catalog pricing, inventory, and status.</p>
            </div>
        </div>

        <div
            data-vue-component="ProductForm"
            data-props='@json($props)'
        ></div>
    </section>
@endsection
