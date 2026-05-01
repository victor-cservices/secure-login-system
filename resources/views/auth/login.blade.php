@extends('layouts.app')

@section('content')
    @php
        $props = [
            'mode' => 'login',
            'action' => route('login'),
            'csrf' => csrf_token(),
            'old' => ['email' => old('email')],
            'loginUrl' => route('login'),
            'registerUrl' => route('register'),
        ];
    @endphp

    <div
        data-vue-component="AuthForm"
        data-props='@json($props)'
    ></div>
@endsection
