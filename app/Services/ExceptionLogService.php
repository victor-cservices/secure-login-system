<?php

namespace App\Services;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ExceptionLogService
{
    public function record(\Throwable $exception): void
    {
        if (! config('exception-logging.enabled', true)) {
            return;
        }

        try {
            $request = app()->bound('request') ? request() : null;
            $statusCode = $this->statusCode($exception);
            $severity = $this->severity($exception, $statusCode);

            Log::channel(config('exception-logging.channel', 'exceptions'))
                ->log($this->logLevel($severity), 'Application exception reported.', [
                    'type' => $exception::class,
                    'status_code' => $statusCode,
                    'severity' => $severity,
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'method' => $request?->method(),
                    'url' => $request?->fullUrl(),
                    'ip' => $request?->ip(),
                    'user_id' => $request?->user()?->id,
                    'request_payload' => $request ? $this->sanitizedInput($request) : null,
                    'headers' => $request ? $this->sanitizedHeaders($request) : null,
                    'trace' => $this->trace($exception),
                    'reported_at' => now()->toJSON(),
                ]);
        } catch (\Throwable) {
            //
        }
    }

    private function statusCode(\Throwable $exception): int
    {
        return match (true) {
            $exception instanceof AuthorizationException => $exception->status() ?? 403,
            $exception instanceof ModelNotFoundException => 404,
            $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
            default => 500,
        };
    }

    private function severity(\Throwable $exception, int $statusCode): string
    {
        $severityByType = config('exception-logging.severity_by_type', []);

        foreach ($severityByType as $type => $severity) {
            if ($exception instanceof $type) {
                return $severity;
            }
        }

        return match (true) {
            $statusCode >= 500 => 'critical',
            $statusCode === 429 => 'medium',
            $statusCode >= 400 => 'warning',
            default => 'medium',
        };
    }

    private function logLevel(string $severity): string
    {
        return match ($severity) {
            'critical' => 'critical',
            'warning' => 'warning',
            default => 'error',
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function sanitizedInput(Request $request): array
    {
        return $request->except(config('exception-logging.hidden_inputs', []));
    }

    /**
     * @return array<string, mixed>
     */
    private function sanitizedHeaders(Request $request): array
    {
        $hiddenHeaders = array_map(
            'strtolower',
            config('exception-logging.hidden_headers', []),
        );

        return collect($request->headers->all())
            ->reject(fn (mixed $value, string $header): bool => in_array(strtolower($header), $hiddenHeaders, true))
            ->all();
    }

    private function trace(\Throwable $exception): string
    {
        return substr(
            $exception->getTraceAsString(),
            0,
            (int) config('exception-logging.max_trace_length', 8000),
        );
    }
}
