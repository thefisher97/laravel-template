<?php

namespace App\Models;

use App\Enums\CategoryStatus;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Category Model - Example Reference Module.
 */
class Category extends Model
{
    use HasFactory, SoftDeletes, HasAuditLog;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
    ];

    /**
     * Cast attributes to native PHP types/enums.
     */
    protected $casts = [
        'status' => CategoryStatus::class,
    ];
}
