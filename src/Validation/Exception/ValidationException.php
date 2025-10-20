<?php

declare(strict_types=1);

namespace Spiral\RoadRunnerLaravel\Validation\Exception;

use Spiral\RoadRunner\GRPC\Exception\GRPCException;
use Spiral\RoadRunner\GRPC\StatusCode;

/**
 * GRPC validation exception for form request validation failures.
 *
 * This exception is thrown when validation fails and provides GRPC-compatible
 * error codes and messages that can be properly handled by GRPC clients.
 */
class ValidationException extends GRPCException
{
    protected const CODE = StatusCode::INVALID_ARGUMENT;

    /**
     * Validation errors array.
     */
    private array $errors = [];

    /**
     * Create a new validation exception with validation errors.
     */
    public static function withErrors(
        array $errors = [],
        string $message = 'Validation failed',
        int $code = StatusCode::INVALID_ARGUMENT,
    ): self {
        $instance = new self(
            message: $message . (empty($errors) ? '' : ': ' . self::formatErrorsForMessage($errors)),
            code: $code,
        );
        $instance->errors = $errors;
        
        return $instance;
    }

    /**
     * Get validation errors.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Create ValidationException from Laravel's ValidationException.
     */
    public static function fromLaravelValidation(\Illuminate\Validation\ValidationException $exception): self
    {
        return self::withErrors(
            errors: $exception->errors(),
            message: $exception->getMessage(),
        );
    }

    /**
     * Create ValidationException for authorization failure.
     */
    public static function unauthorized(string $message = 'This action is unauthorized.'): self
    {
        return new self(
            message: $message,
            code: StatusCode::PERMISSION_DENIED,
        );
    }

    /**
     * Format validation errors for exception message.
     */
    private static function formatErrorsForMessage(array $errors): string
    {
        $formattedErrors = [];
        
        foreach ($errors as $field => $messages) {
            $formattedErrors[] = $field . ': ' . implode(', ', (array) $messages);
        }

        return implode('; ', $formattedErrors);
    }
}