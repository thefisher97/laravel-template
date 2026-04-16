<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model to store login activity and device fingerprints.
 */
class LoginHistory extends Model
{
    /**
     * Disable updated_at as this is an immutable log.
     */
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'status',
        'ip_address',
        'user_agent',
        'browser_platform',
        'browser_timezone',
        'browser_language',
        'screen_resolution',
    ];

    /**
     * Link to the user who made the attempt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
