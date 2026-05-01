<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\ProductComment;
use App\Models\Task;
use App\Policies\ProductCommentPolicy;
use App\Policies\ProductPolicy;
use App\Policies\TaskPolicy;
use App\Services\Payments\GcashPaymentGateway;
use App\Services\Payments\PaymentGatewayResolver;
use App\Services\Payments\PaypalPaymentGateway;
use App\Services\Payments\StripePaymentGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentGatewayResolver::class, fn (): PaymentGatewayResolver => new PaymentGatewayResolver([
            new PaypalPaymentGateway,
            new StripePaymentGateway,
            new GcashPaymentGateway,
        ]));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(ProductComment::class, ProductCommentPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);

        RateLimiter::for('tasks-api', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
