<?php

namespace App\Providers;

use App\Models\SitePage;
use App\Models\User;
use App\Notifications\InstitutionActivity;
use App\Notifications\ProviderActivity;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-admin', fn (User $user): bool => (bool) $user->is_admin);
        Gate::define('use-institution-inbox', fn (User $user): bool => ! $user->is_admin && in_array($user->account_type, ['Institution', 'Provider', 'Family'], true));
        Gate::define('manage-institution', fn (User $user): bool => $user->account_type === 'Institution' && ! $user->is_admin);
        Gate::define('manage-provider', fn (User $user): bool => $user->account_type === 'Provider' && ! $user->is_admin);
        View::composer('components.valynk-logo', function (BladeView $view): void {
            if (filled($view->getData()['path'] ?? null)) {
                return;
            }

            $attributes = request()->attributes;
            if (! $attributes->has('valynkLogoPath')) {
                $home = SitePage::query()->firstWhere('slug', 'home');
                $attributes->set('valynkLogoPath', data_get($home?->content, 'copy.navigation.marketing_logo_path')
                    ?: config('site-page-copy.home.navigation.marketing_logo_path', 'images/valynk-marketing-logo.webp'));
            }

            $view->with('path', $attributes->get('valynkLogoPath'));
        });
        View::composer('account.partials.provider-header', function (BladeView $view): void {
            $user = request()->user();
            $view->with('providerUnreadCount', $user?->can('manage-provider')
                ? $user->unreadNotifications()->where('type', ProviderActivity::class)->count()
                : 0);
        });
        View::composer([
            'account.partials.institution-sidebar',
            'account.partials.institution-header',
            'account.partials.institution-records-heading',
        ], function (BladeView $view): void {
            $user = request()->user();
            if (! $user?->can('manage-institution')) {
                return;
            }

            $attributes = request()->attributes;
            if (! $attributes->has('institutionUnreadActivity')) {
                $attributes->set('institutionUnreadActivity', $user->unreadNotifications()->where('type', InstitutionActivity::class)->count());
            }
            $view->with('institutionUnreadActivity', $attributes->get('institutionUnreadActivity'));
        });
    }
}
