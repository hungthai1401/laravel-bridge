<?php

declare(strict_types=1);

namespace Spiral\RoadRunnerLaravel\Validation\FormRequest;

use Illuminate\Http\Request;
use Spiral\Interceptors\Context\CallContextInterface;
use Spiral\Interceptors\HandlerInterface;

/**
 * Base FormRequest attribute for HTTP request validation.
 *
 * This class provides a foundation for creating form validation attributes
 * that can be applied to controller methods or classes in RoadRunner HTTP workers.
 *
 * Usage example:
 * ```
 * #[FormRequest(
 *     rules: ['name' => 'required|string|max:255', 'email' => 'required|email'],
 *     messages: ['name.required' => 'Name is required'],
 *     authorize: true
 * )]
 * public function store(Request $request): Response
 * {
 *     // Validated data is available in $request
 *     return response()->json(['success' => true]);
 * }
 * ```
 */
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS | \Attribute::IS_REPEATABLE)]
class FormRequest implements FormRequestInterface
{
    /**
     * @param array<string, mixed> $rules Validation rules
     * @param array<string, string> $messages Custom validation messages
     * @param array<string, string> $attributes Custom attribute names
     * @param bool $authorized Whether the request is authorized
     */
    public function __construct(
        private readonly array $rules = [],
        private readonly array $messages = [],
        private readonly array $attributes = [],
        private readonly bool $authorized = true,
    ) {}

    public function authorize(Request $request): bool
    {
        return $this->authorized;
    }

    public function rules(Request $request): array
    {
        return $this->rules;
    }

    public function messages(Request $request): array
    {
        return $this->messages;
    }

    public function attributes(Request $request): array
    {
        return $this->attributes;
    }

    /**
     * This method is required by InterceptorInterface but handled by FormRequestInterceptor.
     *
     * @codeCoverageIgnore
     */
    public function intercept(CallContextInterface $context, HandlerInterface $handler): mixed
    {
        return $handler->handle($context);
    }
}
