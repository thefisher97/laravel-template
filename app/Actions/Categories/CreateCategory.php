<?php

namespace App\Actions\Categories;

use App\Actions\BaseAction;
use App\Enums\CategoryStatus;
use App\Models\Category;
use App\Support\UseCaseResult;
use Illuminate\Support\Str;

/**
 * Action to handle the creation of a new category.
 */
class CreateCategory extends BaseAction
{
    /**
     * Logic to create a category with validated data.
     */
    protected function handle(mixed ...$args): UseCaseResult
    {
        $data = $args[0]; // Assuming an array or validated object

        $category = Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? CategoryStatus::ACTIVE,
        ]);

        return UseCaseResult::success(
            data: $category,
            message: 'Category created successfully.',
            statusCode: 201
        );
    }
}
