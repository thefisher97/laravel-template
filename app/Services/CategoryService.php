<?php

namespace App\Services;

use App\Actions\Categories\CreateCategory;
use App\Support\UseCaseResult;

/**
 * Service to coordinate category operations.
 */
class CategoryService extends BaseService
{
    public function __construct(
        protected CreateCategory $createAction
    ) {}

    /**
     * Coordinate category creation with potential side effects.
     */
    public function create(array $data): UseCaseResult
    {
        $result = $this->createAction->execute($data);

        if ($result->success) {
            $this->logSuccess("New category created via Service: {$result->data->name}");
        } else {
            $this->logError("Failed to create category: {$result->message}");
        }

        return $result;
    }
}
