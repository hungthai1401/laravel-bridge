<?php

declare(strict_types=1);

namespace Spiral\RoadRunnerLaravel\Validation\Interceptor;

use Illuminate\Contracts\Validation\Factory as ValidationFactoryContract;
use Illuminate\Http\Request;
use Spiral\Interceptors\Context\CallContextInterface;
use Spiral\Interceptors\HandlerInterface;
use Spiral\Interceptors\InterceptorInterface;
use Spiral\RoadRunnerLaravel\Validation\Exception\ValidationException;
use Spiral\RoadRunnerLaravel\Validation\FormRequest\FormRequestInterface;

/**
 * Interceptor for processing form validation using FormRequest.
 *
 * This interceptor automatically validates incoming HTTP requests based on FormRequest rules
 * defined in class or method attributes. It integrates with Laravel's validation system
 * to provide seamless request validation in RoadRunner HTTP workers.
 *
 * Usage example:
 * ```
 * #[FormRequest(rules: ['name' => 'required|string', 'email' => 'required|email'])]
 * class UserController
 * {
 *     #[FormRequest(rules: ['id' => 'required|integer|min:1'])]
 *     public function show(Request $request): Response
 *     {
 *         // Request is automatically validated
 *         return response()->json(['user' => User::find($request->id)]);
 *     }
 * }
 * ```
 */
class FormRequestInterceptor implements InterceptorInterface
{
    public function __construct(
        private readonly ValidationFactoryContract $validationFactory,
        private readonly Request $request,
    ) {}

    /**
     * @throws ValidationException
     * @throws \Throwable
     */
    public function intercept(CallContextInterface $context, HandlerInterface $handler): mixed
    {
        $reflection = $context->getTarget()->getReflection();
        if ($reflection === null) {
            return $handler->handle($context);
        }

        $formRequests = $this->getFormRequestAttributes($reflection);

        if (empty($formRequests)) {
            return $handler->handle($context);
        }

        foreach ($formRequests as $formRequest) {
            $this->validateRequest($formRequest);
        }

        return $handler->handle($context);
    }

    /**
     * Get FormRequest attributes from method and class.
     *
     * @param \ReflectionMethod|\ReflectionClass<object> $reflection
     * @return FormRequestInterface[]
     */
    private function getFormRequestAttributes(\ReflectionMethod|\ReflectionClass $reflection): array
    {
        $formRequests = [];

        if ($reflection instanceof \ReflectionMethod) {
            // Get class-level attributes
            $declaringClass = $reflection->getDeclaringClass();
            $classAttrs = $declaringClass !== null
                ? $declaringClass->getAttributes(FormRequestInterface::class, \ReflectionAttribute::IS_INSTANCEOF)
                : [];

            foreach ($classAttrs as $attr) {
                $formRequests[] = $attr->newInstance();
            }

            // Get method-level attributes
            $methodAttrs = $reflection->getAttributes(FormRequestInterface::class, \ReflectionAttribute::IS_INSTANCEOF);
            foreach ($methodAttrs as $attr) {
                $formRequests[] = $attr->newInstance();
            }
        } elseif ($reflection instanceof \ReflectionClass) {
            // Get class-level attributes only
            $classAttrs = $reflection->getAttributes(FormRequestInterface::class, \ReflectionAttribute::IS_INSTANCEOF);
            foreach ($classAttrs as $attr) {
                $formRequests[] = $attr->newInstance();
            }
        }

        return $formRequests;
    }

    /**
     * Validate the request using the FormRequest rules.
     *
     * @throws ValidationException
     */
    private function validateRequest(FormRequestInterface $formRequest): void
    {
        if (!$formRequest->authorize($this->request)) {
            throw ValidationException::unauthorized();
        }

        $rules = $formRequest->rules($this->request);
        if (empty($rules)) {
            return;
        }

        $validator = $this->validationFactory->make(
            $this->request->all(),
            $rules,
            $formRequest->messages($this->request),
            $formRequest->attributes($this->request),
        );

        if ($validator->fails()) {
            throw ValidationException::withErrors(
                errors: $validator->errors()->toArray(),
                message: 'The given data was invalid',
            );
        }
    }
}
