<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->brandName('Taxi Tocumen')
            ->brandLogo(new HtmlString('
                <div class="tocumen-panel-brand">
                    <span class="tocumen-panel-brand__mark">T</span>
                    <span class="tocumen-panel-brand__copy">
                        <span class="tocumen-panel-brand__eyebrow">Reserva de taxis</span>
                        <span class="tocumen-panel-brand__name">Taxi Tocumen</span>
                    </span>
                </div>
            '))
            ->brandLogoHeight('2.5rem')
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                fn (): string => Blade::render('
                    <style>
                        .fi-simple-layout {
                            background-image:
                                linear-gradient(rgba(16, 37, 66, 0.58), rgba(0, 15, 97, 0.72)),
                                url("/images/login-bg.jpg") !important;
                            background-size: cover !important;
                            background-position: center !important;
                            background-repeat: no-repeat !important;
                            background-attachment: fixed !important;
                        }

                        .fi-simple-layout main,
                        .fi-simple-layout .bg-gray-50,
                        .fi-simple-layout .dark\:bg-gray-950,
                        .fi-simple-layout > div {
                            background-color: transparent !important;
                        }

                        .fi-simple-main {
                            background-color: rgba(255, 255, 255, 0.88) !important;
                            backdrop-filter: blur(18px) !important;
                            -webkit-backdrop-filter: blur(18px) !important;
                            border: 1px solid rgba(255, 255, 255, 0.45) !important;
                            border-radius: 1.25rem !important;
                            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.32) !important;
                        }

                        .dark .fi-simple-main {
                            background-color: rgba(16, 37, 66, 0.86) !important;
                            border-color: rgba(255, 255, 255, 0.14) !important;
                        }

                        .fi-simple-main label,
                        .fi-simple-main .fi-fo-field-wrp-label {
                            color: #102542 !important;
                            font-weight: 700 !important;
                        }

                        .dark .fi-simple-main label,
                        .dark .fi-simple-main .fi-fo-field-wrp-label {
                            color: #ffffff !important;
                        }
                    </style>
                '),
            )
            ->theme(asset('css/filament/admin/theme.css'))
            ->colors([
                'primary' => Color::hex('#001689'),
                'info'    => Color::hex('#3b49bf'),
                'warning' => Color::hex('#ffb800'),
                'success' => Color::hex('#16a34a'),
                'danger'  => Color::hex('#c8102e'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString('
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            const signals = {
                                browser_platform: navigator.platform,
                                browser_timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
                                browser_language: navigator.language,
                                screen_resolution: window.screen.width + "x" + window.screen.height
                            };

                            for (const [key, value] of Object.entries(signals)) {
                                const input = document.getElementById("signal_" + key);
                                if (input) {
                                    input.value = value;
                                    // Trigger Livewire update if necessary
                                    input.dispatchEvent(new Event("input"));
                                }
                            }
                        });
                    </script>
                '),
            );
;
    }
}
