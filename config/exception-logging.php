<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return [
    'enabled' => env('EXCEPTION_FILE_LOGGING_ENABLED', true),

    'channel' => env('EXCEPTION_LOG_CHANNEL', 'exceptions'),

    'max_trace_length' => env('EXCEPTION_LOG_TRACE_LENGTH', 8000),

    'severity_by_type' => [
        AuthorizationException::class => 'warning',
        ModelNotFoundException::class => 'warning',
        TooManyRequestsHttpException::class => 'medium',
    ],

    'hidden_inputs' => [
        'password',
        'password_confirmation',
        'current_password',
        'token',
    ],

    'hidden_headers' => [
        'authorization',
        'cookie',
        'x-xsrf-token',
    ],
];
