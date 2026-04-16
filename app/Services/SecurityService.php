<?php

namespace App\Services;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Support\Facades\Log;

/**
 * Service to handle security-related logic such as fingerprinting and device checks.
 */
class SecurityService extends BaseService
{
    /**
     * Resolve and clean device signals from raw form data.
     */
    public function resolveDeviceSignal(array $data): array
    {
        return [
            'platform' => $data['browser_platform'] ?? 'unknown',
            'timezone' => $data['browser_timezone'] ?? 'unknown',
            'language' => $data['browser_language'] ?? 'unknown',
            'resolution' => $data['screen_resolution'] ?? 'unknown',
            'user_agent' => request()->userAgent(),
        ];
    }

    /**
     * Validate if the user is allowed to login from the resolved device.
     * This is a skeleton for future policy implementation.
     */
    public function validateDeviceAccess(User $user, array $deviceData): bool
    {
        // Example: Check if device fingerprint exists in user's known devices
        // For now, we return true but log the attempt.
        
        Log::info("Access attempt validation for User: {$user->email}", $deviceData);

        return true;
    }

    /**
     * Record the login attempt in the database for auditing and fingerprinting.
     */
    public function recordLoginAttempt(User $user, array $deviceData, string $status = 'success'): void
    {
        LoginHistory::create([
            'user_id' => $user->id,
            'status' => $status,
            'ip_address' => request()->ip(),
            'user_agent' => $deviceData['user_agent'],
            'browser_platform' => $deviceData['platform'],
            'browser_timezone' => $deviceData['timezone'],
            'browser_language' => $deviceData['language'],
            'screen_resolution' => $deviceData['resolution'],
        ]);
    }
}
