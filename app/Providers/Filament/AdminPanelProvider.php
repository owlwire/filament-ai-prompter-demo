<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Owlwire\FilamentAiPrompter\AiPrompterPlugin;
use Owlwire\FilamentAiPrompter\QuickAction;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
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
            ->plugin(
                AiPrompterPlugin::make()
                    ->systemPrompt('We are Bean & Co., a Portuguese wholesaler of coffee machines, grinders and coffee beans selling to cafés, hotels and restaurants. Prices are in EUR.')
                    ->hiddenAttributes(['tax_number'])
                    ->navigationSort(-1)
                    ->quickActions([
                        QuickAction::make('orders')
                            ->label('Orders summary')
                            ->icon('heroicon-o-shopping-bag')
                            ->scope('order')
                            ->prompt('Summarise recent orders: totals, statuses and top customers.'),
                        QuickAction::make('stock')
                            ->label('Low stock')
                            ->icon('heroicon-o-exclamation-triangle')
                            ->scope('product')
                            ->prompt('Which products are out of stock or running low? What should I reorder?'),
                        QuickAction::make('customers')
                            ->label('Customers by city')
                            ->icon('heroicon-o-map-pin')
                            ->scope('customer')
                            ->prompt('Show a table with the number of customers per city.'),
                    ]),
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
