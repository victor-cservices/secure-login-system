@extends('layouts.app')

@section('content')
    @php
        $props = [
            'action' => route('products.store'),
            'method' => 'POST',
            'submit' => 'Create product',
            'csrf' => csrf_token(),
            'product' => [
                'sku' => old('sku', ''),
                'name' => old('name', ''),
                'description' => old('description', ''),
                'image_url' => null,
                'price' => old('price', '0.00'),
                'stock' => old('stock', 0),
                'is_active' => old('is_active', true),
            ],
            'cancelUrl' => route('products.index'),
        ];
    @endphp

    <section class="panel">
        <div class="page-head">
            <div>
                <h1>New product</h1>
                <p class="muted">Add a sellable product record for the ecommerce catalog.</p>
            </div>
        </div>

        <div
            data-vue-component="ProductForm"
            data-props='@json($props)'
        ></div>
    </section>
@endsection
