<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Resources\ClienteResource;
use App\Filament\Resources\AgendamentoResource;
use App\Filament\Resources\PlanoResource;
use App\Filament\Resources\ServicoResource;
use Filament\Enums\ThemeMode;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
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
            ->login()
            ->brandName('JC Barbers')
            ->brandLogo(asset('images/jc-barbers-logo.jpg'))
            ->brandLogoHeight('3.5rem')
            ->favicon(asset('images/jc-barbers-logo.jpg'))
            ->darkModeBrandLogo(asset('images/jc-barbers-logo.jpg'))
            ->defaultThemeMode(ThemeMode::Dark)
            ->colors([
                // Paleta do site JC Barbers: azul "azure" hsl(205 39% L) + neutros "noir".
                // 500 = cor principal do site (#406f91), 400 = "azure glow".
                'primary' => [
                    50 => '#f1f5f9',
                    100 => '#e3ecf3',
                    200 => '#c6d9e6',
                    300 => '#9cbcd3',
                    400 => '#6a9bbe',
                    500 => '#406f91',
                    600 => '#355c79',
                    700 => '#2c4c63',
                    800 => '#223c4e',
                    900 => '#162632',
                    950 => '#101b23',
                ],
                'gray' => Color::Neutral,
            ])
            ->resources([
                ClienteResource::class,
                AgendamentoResource::class,
                PlanoResource::class,
                ServicoResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            // O menu do usuário (perfil, tema, sair) fica no rodapé da sidebar,
            // no lugar do card "Bem-vindo / Logout" do dashboard e do avatar da topbar.
            ->userMenu(false)
            ->renderHook(
                \Filament\View\PanelsRenderHook::STYLES_AFTER,
                fn () => view('filament.custom-styles')
            )
            ->renderHook(
                \Filament\View\PanelsRenderHook::SIDEBAR_FOOTER,
                fn () => view('filament.sidebar-user-menu')
            )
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
            ]);
    }
}

