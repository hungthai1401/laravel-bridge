<?php

declare(strict_types=1);

namespace Spiral\RoadRunnerLaravel\Validation\FormRequest;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Request;
use Spiral\Interceptors\Context\CallContextInterface;
use Spiral\Interceptors\HandlerInterface;

/**
 * Abstract base class for complex form request validation.
 *
 * Extend this class when you need more sophisticated validation logic,
 * conditional rules, or custom authorization logic.
 *
 * Usage example:
 * ```
 * #[CreateUserRequest]
 * class UserController
 * {
 *     public function store(Request $request): Response
 *     {
 *         // Request is validated according to CreateUserRequest rules
 *         return response()->json(['user' => User::create($request->validated())]);
 *     }
 * }
 *
 * #[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
 * class CreateUserRequest extends AbstractFormRequest
 * {
 *     public function rules(Request $request): array
 *     {
 *         return [
 *             'name' => 'required|string|max:255',
 *             'email' => 'required|email|unique:users,email',
 *             'password' => 'required|string|min:8|confirmed',
 *         ];
 *     }
 *
 *     public function authorize(Request $request): bool
 *     {
 *         return $request->user()?->can('create', User::class) ?? false;
 *     }
 * }
 * ```
 */
abstract class AbstractFormRequest implements FormRequestInterface
{
    public function messages(Request $request): array
    {
        return [];
    }

    public function attributes(Request $request): array
    {
        return [];
    }

    public function authorize(Request $request): bool
    {
        return true;
    }

    /**
     * Configure the validator instance.
     * Override this method to add custom validation logic.
     */
    public function withValidator(Validator $validator): void
    {
        // Override in subclasses if needed
    }

    /**
     * Configure additional validation rules after the initial validation.
     * Override this method to add conditional validation.
     */
    public function after(Validator $validator): void
    {
        // Override in subclasses if needed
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
