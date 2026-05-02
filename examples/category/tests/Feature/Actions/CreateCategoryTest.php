<?php

use App\Actions\Categories\CreateCategory;
use App\Enums\CategoryStatus;
use App\Models\Category;

/**
 * Functional test for Category Creation Action.
 */
test('it can create a category with validated data', function () {
    // Arrange
    $action = new CreateCategory();
    $data = [
        'name' => 'Technics',
        'description' => 'Electronic devices and tools',
        'status' => CategoryStatus::ACTIVE
    ];

    // Act
    $result = $action->execute($data);

    // Assert
    expect($result->success)->toBeTrue()
        ->and($result->data)->toBeInstanceOf(Category::class)
        ->and($result->data->name)->toBe('Technics')
        ->and($result->data->slug)->toBe('technics');

    $this->assertDatabaseHas('categories', [
        'name' => 'Technics',
        'slug' => 'technics'
    ]);
});

test('it uses default status if not provided', function () {
    $action = new CreateCategory();
    $data = ['name' => 'Default Category'];

    $result = $action->execute($data);

    expect($result->data->status)->toBe(CategoryStatus::ACTIVE);
});
