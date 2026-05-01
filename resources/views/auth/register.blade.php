@extends('layouts.app')

@section('content')
    @php
        $props = [
            'mode' => 'register',
            'action' => route('register'),
            'csrf' => csrf_token(),
            'old' => ['name' => old('name'), 'email' => old('email')],
            'loginUrl' => route('login'),
            'registerUrl' => route('register'),
        ];
    @endphp

    <div
        data-vue-component="AuthForm"
        data-props='@json($props)'
    ></div>
@endsection
