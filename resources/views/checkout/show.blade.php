@extends('layouts.app')

@section('content')
    @php
        $props = [
            'mode' => 'checkout',
            'lines' => $lines->map(fn ($line) => [
                'product' => [
                    'id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'sku' => $line['product']->sku,
                    'price' => number_format((float) $line['product']->price, 2),
                    'stock' => $line['product']->stock,
                    'image_url' => $line['product']->image_path ? asset('storage/'.$line['product']->image_path) : null,
                ],
                'quantity' => $line['quantity'],
                'subtotal' => $line['subtotal'],
            ])->values(),
            'total' => $total,
            'checkoutSubmitUrl' => route('checkout.store'),
            'cartUrl' => route('cart.index'),
            'productsUrl' => route('products.index'),
            'csrf' => csrf_token(),
        ];
    @endphp

    <div
        data-vue-component="CartCheckout"
        data-props='@json($props)'
    ></div>
@endsection
