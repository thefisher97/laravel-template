<?php

namespace App\Actions;

use App\Support\UseCaseResult;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Base Action class to enforce transactional consistency and standard returns.
 */
abstract class BaseAction
{
    /**
     * Execute the use case within a transaction.
     */
    public function execute(mixed ...$args): UseCaseResult
    {
        try {
            return DB::transaction(fn () => $this->handle(...$args));
        } catch (Throwable $e) {
            report($e);
            return UseCaseResult::error(
                message: 'An unexpected error occurred during the process.',
                errors: config('app.debug') ? [$e->getMessage()] : [],
                statusCode: 500
            );
        }
    }

    /**
     * The actual logic of the action.
     */
    abstract protected function handle(mixed ...$args): UseCaseResult;
}
