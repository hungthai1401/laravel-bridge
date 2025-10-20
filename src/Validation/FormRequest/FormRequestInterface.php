<?php

declare(strict_types=1);

namespace Spiral\RoadRunnerLaravel\Validation\FormRequest;

use Illuminate\Http\Request;
use Spiral\Interceptors\InterceptorInterface;

/**
 * Interface for form request validation attributes.
 *
 * Classes implementing this interface can be used as attributes on methods or classes
 * to define validation rules for HTTP requests in RoadRunner workers.
 */
interface FormRequestInterface extends InterceptorInterface
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(Request $request): array;

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(Request $request): array;

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(Request $request): array;
}
