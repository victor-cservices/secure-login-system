@extends('layouts.app')

@section('content')
    @php
        $props = [
            'comments' => $comments->getCollection()->map(fn ($comment) => [
                'id' => $comment->id,
                'product' => $comment->product->name,
                'sku' => $comment->product->sku,
                'author' => $comment->user->name,
                'body' => $comment->body,
                'created_at' => $comment->created_at->format('M d, Y'),
                'can_update' => auth()->user()->can('update', $comment),
                'can_delete' => auth()->user()->can('delete', $comment),
                'edit_url' => route('product-comments.edit', $comment),
                'delete_url' => route('product-comments.destroy', $comment),
            ])->values(),
            'links' => $comments->linkCollection(),
            'createUrl' => route('product-comments.create'),
            'csrf' => csrf_token(),
        ];
    @endphp

    <div
        data-vue-component="ProductCommentIndex"
        data-props='@json($props)'
    ></div>
@endsection
