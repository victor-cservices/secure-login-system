@extends('layouts.app')

@section('content')
    @php
        $props = [
            'action' => route('product-comments.update', $comment),
            'method' => 'PUT',
            'submit' => 'Save changes',
            'csrf' => csrf_token(),
            'comment' => [
                'product_id' => old('product_id', $comment->product_id),
                'body' => old('body', $comment->body),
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
                <h1>Edit product comment</h1>
                <p class="muted">Owners can edit their own comments. Admins can edit any comment.</p>
            </div>
        </div>

        <div
            data-vue-component="ProductCommentForm"
            data-props='@json($props)'
        ></div>
    </section>
@endsection
