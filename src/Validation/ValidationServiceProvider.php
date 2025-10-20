<?php

declare(strict_types=1);

namespace Spiral\RoadRunnerLaravel\Validation;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Validation\Factory as ValidationFactoryContract;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Spiral\RoadRunnerLaravel\Validation\Interceptor\FormRequestInterceptor;

/**
 * Service provider for validation-related functionality in RoadRunner Laravel Bridge.
 *
 * This provider registers validation interceptors and services required for
 * form validation and other validation-specific features.
 */
class ValidationServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerFormRequestInterceptor();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Register the FormRequest interceptor.
     */
    protected function registerFormRequestInterceptor(): void
    {
        $this->app->bind(FormRequestInterceptor::class, static function (Application $app): FormRequestInterceptor {
            return new FormRequestInterceptor(
                validationFactory: $app->make(ValidationFactoryContract::class),
                request: $app->make(Request::class),
            );
        });
    }
}
