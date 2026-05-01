@extends('layouts.app')

@section('content')
    @php
        $props = [
            'action' => route('product-comments.store'),
            'method' => 'POST',
            'submit' => 'Create comment',
            'csrf' => csrf_token(),
            'comment' => [
                'product_id' => old('product_id', ''),
                'body' => old('body', ''),
            ],
            'products' => $products->map(fn ($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
            ])->values(),
            'cancelUrl' => route('product-comments.index'),
        ];
    @endphp

    <section class="panel">
        <div class="page-head">
            <div>
                <h1>New product comment</h1>
                <p class="muted">This module uses hardcoded Laravel policy rules, not database RBAC route permissions.</p>
            </div>
        </div>

        <div
            data-vue-component="ProductCommentForm"
            data-props='@json($props)'
        ></div>
    </section>
@endsection
