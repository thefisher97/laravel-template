<?php

namespace App\Services;

use App\Support\UseCaseResult;
use Log;

/**
 * Base Service class for complex coordination logic.
 */
abstract class BaseService
{
    /**
     * Standard success logger for services.
     */
    protected function logSuccess(string $message, array $context = []): void
    {
        Log::info("[Service Success]: {$message}", $context);
    }

    /**
     * Standard error logger for services.
     */
    protected function logError(string $message, array $context = []): void
    {
        Log::error("[Service Error]: {$message}", $context);
    }

    /**
     * Helper to wrap results.
     */
    protected function result(bool $success, mixed $data = null, string $message = '', int $statusCode = 200): UseCaseResult
    {
        return $success 
            ? UseCaseResult::success($data, $message, $statusCode)
            : UseCaseResult::error($message, [], $statusCode);
    }
}
