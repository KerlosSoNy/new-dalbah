<?php

namespace App\Providers\Filament;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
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
            ->login()
            ->brandName(function () {
                $locale = app()->getLocale();
                return __('translations.app_name', locale: $locale);
            })
            ->authGuard('web')
            ->passwordReset()
            ->emailVerification()
            ->emailChangeVerification()
            ->multiFactorAuthentication([
                AppAuthentication::make()
                    ->recoverable()
                    ->codeWindow(4)
                    ->brandName('Menu Platform')
                    ->recoveryCodeCount(10)
                    ->regenerableRecoveryCodes(false),
                EmailAuthentication::make()
                    ->codeExpiryMinutes(4),
            ])
            ->profile()
            ->font('Alexandria')
            ->spa()
            ->maxContentWidth(Width::Full)
            ->sidebarCollapsibleOnDesktop()
            ->collapsibleNavigationGroups()
            ->databaseTransactions()
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->unsavedChangesAlerts()
            ->readOnlyRelationManagersOnResourceViewPagesByDefault()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.authorization'))
                    ->icon('heroicon-o-lock-closed'),

                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.actors'))
                    ->icon('heroicon-o-user-group'),

                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.content'))
                    ->icon('heroicon-o-document-text'),

                // Jobs Management
                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.jobs'))
                    ->icon('heroicon-o-briefcase'),

                //Services Management
                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.services'))
                    ->icon('heroicon-o-building-office'),

                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.form-management'))
                    ->icon('heroicon-o-light-bulb'),

                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.system-management'))
                    ->icon('heroicon-o-cog-8-tooth'),

                NavigationGroup::make()
                    ->label(fn(): string => __('translations.groups.pages'))
                    ->icon('heroicon-o-document'),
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
            ]);
    }
}
