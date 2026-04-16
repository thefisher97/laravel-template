<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasAuditLog;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'can_access_executive', // Flag for the manual portal
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Determine if the user can access the manual executive portal.
     */
    public function canAccessExecutivePanel(): bool
    {
        // For the template, we check a simple boolean flag.
        // In production, you might check roles or specific permissions.
        return $this->can_access_executive === true && $this->isActive();
    }

    /**
     * Determine if the user is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Policy check for device-based login restriction.
     * This is a skeleton for the logic seen in 'diplomatico'.
     */
    public function allowsLoginFromResolvedDevice(array $device): bool
    {
        // Default policy: Allow all.
        // Implement logic here to restrict access to known devices if needed.
        return true;
    }
}
