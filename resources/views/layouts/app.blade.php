<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Secure Task List MIT-315-A') }}</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <nav class="nav" aria-label="Main navigation">
            <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Secure Task List MIT-315-A</a>
            <div class="nav-links">
                @auth
                    <span class="muted">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('products.index') }}">Products</a>
                    <a href="{{ route('cart.index') }}">Cart</a>
                    <a href="{{ route('product-comments.index') }}">Comments</a>
                    <a href="{{ route('tasks.index') }}">Tasks</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users') }}">Users</a>
                        <a href="{{ route('admin.roles.index') }}">Role Access</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="link-button" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="container">
        @if(session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        @if(session('receipt'))
            <div class="status">
                <strong>Payment receipt</strong>
                <div>Gateway: {{ ucfirst(session('receipt.gateway')) }}</div>
                <div>Total: PHP {{ session('receipt.total') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
