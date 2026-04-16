<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Component;
use Filament\Forms\Components\Hidden;
use App\Models\User;
use App\Services\SecurityService;
use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

/**
 * Custom Login page to override default Filament behaviors.
 * Inspired by the 'RestrictedAdminLogin' from the diplomatico project.
 */
class CustomLogin extends BaseLogin
{
    /**
     * Override the heading to return an empty string for a cleaner UI.
     * This removes the default "Sign in to your account" text.
     */
    public function getHeading(): string|Htmlable
    {
        return new HtmlString('');
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getRememberFormComponent(),
                        ...$this->getFrontendSignalComponents(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function getFrontendSignalComponents(): array
    {
        return [
            $this->makeFrontendHidden('browser_platform'),
            $this->makeFrontendHidden('browser_timezone'),
            $this->makeFrontendHidden('browser_language'),
            $this->makeFrontendHidden('screen_resolution'),
        ];
    }

    protected function makeFrontendHidden(string $name): Component
    {
        return Hidden::make($name)
            ->default('')
            ->extraAttributes([
                'id' => "signal_{$name}",
                'data-signal' => $name,
            ]);
    }

    /**
     * Override authenticate to integrate persistent signal validation.
     */
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();
        
        // 1. Resolve fingerprints
        $securityService = app(SecurityService::class);
        $deviceData = $securityService->resolveDeviceSignal($data);
        
        // 2. Locate user
        /** @var User|null $user */
        $user = User::query()->where('email', $data['email'])->first();

        // 3. Optional: Validate device before regular authentication attempt
        if ($user && ! $securityService->validateDeviceAccess($user, $deviceData)) {
            throw ValidationException::withMessages([
                'data.email' => 'Acceso denegado desde este dispositivo.',
            ]);
        }

        // 4. Regular authenticate attempt
        $response = parent::authenticate();

        // 5. If reached here, login was successful. Record it.
        if ($response) {
            $securityService->recordLoginAttempt($user, $deviceData);
        }

        return $response;
    }
}
