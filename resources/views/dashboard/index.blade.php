@extends('layouts.app')

@section('content')
    @php
        $props = [
            'productCount' => $productCount,
            'taskCount' => $taskCount,
            'productsUrl' => route('products.index'),
            'tasksUrl' => route('tasks.index'),
            'products' => $products->map(fn ($product) => [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'description' => $product->description,
                'image_url' => $product->image_path ? asset('storage/'.$product->image_path) : null,
                'price' => number_format((float) $product->price, 2),
                'stock' => $product->stock,
                'is_active' => $product->is_active,
            ])->values(),
            'tasks' => $tasks->map(fn ($task) => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'owner' => $task->user->name,
                'is_completed' => $task->is_completed,
            ])->values(),
        ];
    @endphp

    <div
        data-vue-component="DashboardIndex"
        data-props='@json($props)'
    ></div>
@endsection
