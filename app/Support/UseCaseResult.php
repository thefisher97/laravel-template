<?php

namespace App\Support;

/**
 * Standard Result DTO for Actions and Services.
 */
class UseCaseResult
{
    public function __construct(
        public readonly bool $success,
        public readonly mixed $data = null,
        public readonly ?string $message = null,
        public readonly array $errors = [],
        public readonly int $statusCode = 200
    ) {}

    public static function success(mixed $data = null, string $message = 'Operation successful', int $statusCode = 200): self
    {
        return new self(true, $data, $message, [], $statusCode);
    }

    public static function error(string $message = 'Operation failed', array $errors = [], int $statusCode = 400): self
    {
        return new self(false, null, $message, $errors, $statusCode);
    }
}
