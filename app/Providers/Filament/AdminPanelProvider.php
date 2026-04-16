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
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->colors([
                'primary' => Color::Amber,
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
            /*
            |--------------------------------------------------------------------------
            | Premium Login Experience (Inspired by 'diplomatico')
            |--------------------------------------------------------------------------
            */
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn (): HtmlString => new HtmlString('
                    <style>
                        /* Solo aplicar al layout de auth (Login, Password Reset) */
                        body.fi-body:has(.fi-simple-layout) {
                            background: 
                                linear-gradient(135deg, rgba(7,18,34,0.85) 0%, rgba(16,37,66,0.75) 48%, rgba(7,18,34,0.85) 100%),
                                url("/images/architecture/login-bg.png");
                            background-position: center;
                            background-repeat: no-repeat;
                            background-size: cover;
                            background-attachment: fixed;
                        }

                        /* Glassmorphism en la tarjeta de login */
                        body.fi-body:has(.fi-simple-layout) .fi-simple-main-ctn > div {
                            background: rgba(255, 255, 255, 0.05);
                            backdrop-filter: blur(12px);
                            -webkit-backdrop-filter: blur(12px);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
                            border-radius: 1.5rem;
                        }

                        /* Ajuste de textos para fondo oscuro */
                        body.fi-body:has(.fi-simple-layout) .fi-simple-main-ctn h1,
                        body.fi-body:has(.fi-simple-layout) .fi-simple-main-ctn p,
                        body.fi-body:has(.fi-simple-layout) .fi-simple-main-ctn label {
                            color: white !important;
                        }

                        /* Personalización del botón primario */
                        body.fi-body:has(.fi-simple-layout) .fi-btn-color-primary {
                            background: linear-gradient(90deg, #d4af37 0%, #b8860b 100%);
                            border: none;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 0.05em;
                        }

                        /* Premium Skeleton Animation (Global) */
                        .premium-shimmer {
                            background: linear-gradient(90deg, rgba(255,255,255,0.03) 25%, rgba(255,255,255,0.08) 50%, rgba(255,255,255,0.03) 75%);
                            background-size: 200% 100%;
                            animation: premium-shimmer-loading 1.5s infinite linear;
                            border-radius: 0.5rem;
                        }

                        @keyframes premium-shimmer-loading {
                            from { background-position: 200% 0; }
                            to { background-position: -200% 0; }
                        }
                    </style>
                '),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): HtmlString => new HtmlString('
                    <div style="margin-top:2rem; padding-top:1rem; border-top:1px solid rgba(255,255,255,0.1); text-align:center;">
                        <span style="display:block; font-size:0.65rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:rgba(255,255,255,0.5);">Powered by</span>
                        <span style="display:block; font-size:0.8rem; font-weight:600; color:#d4af37; margin-top:0.25rem;">Antigravity Premium Architecture</span>
                    </div>
                '),
            )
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
    }
}
