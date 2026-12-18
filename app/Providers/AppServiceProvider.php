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
        Gate::define('use-family-workspace', fn (User $user): bool => ! $user->is_admin && in_array($user->account_type, ['Family', 'Individual', 'Individual / Family'], true));
        Gate::define('use-institution-inbox', fn (User $user): bool => ! $user->is_admin && in_array($user->account_type, ['Institution', 'Provider', 'Family'], true));
        Gate::define('manage-institution', fn (User $user): bool => $user->account_type === 'Institution' && ! $user->is_admin);
        Gate::define('manage-school-workspace', fn (User $user): bool => $user->can('manage-admin') || $user->can('manage-institution'));
        Gate::define('manage-organisation', fn (User $user): bool => $user->account_type === 'Organisation' && ! $user->is_admin);
        Gate::define('manage-provider', fn (User $user): bool => $user->account_type === 'Provider' && ! $user->is_admin);
        View::composer(['partials.navbar', 'partials.footer', 'components.valynk-logo'], function (BladeView $view): void {
            $isLogo = $view->name() === 'components.valynk-logo';
            $data = $view->getData();

            if ($isLogo && filled($data['path'] ?? null)) {
                return;
            }

            $attributes = request()->attributes;
            if (! $attributes->has('valynkSharedCopy')) {
                $copy = $data['sharedCopy'] ?? null;
                if ($copy === null) {
                    $home = SitePage::query()->firstWhere('slug', 'home') ?? new SitePage(['slug' => 'home']);
                    $copy = $home->publicCopy();
                }

                $attributes->set('valynkSharedCopy', $copy);
            }

            $copy = $attributes->get('valynkSharedCopy');
            if ($view->name() === 'partials.footer') {
                $view->with('footer', $copy['footer']);

                return;
            }

            $navigation = $copy['navigation'];
            $navigation['marketing_logo_path'] = $navigation['marketing_logo_path']
                ?: config('site-page-copy.home.navigation.marketing_logo_path', 'images/valynk-marketing-logo.webp');

            if (! $isLogo) {
                $view->with('navigation', $navigation);
            } else {
                $view->with('path', $navigation['marketing_logo_path']);
            }
        });
        View::composer('account.partials.provider-sidebar', function (BladeView $view): void {
            $user = request()->user();
            $view->with('providerUnreadCount', $user?->can('manage-provider')
                ? $user->unreadNotifications()->where('type', ProviderActivity::class)->count()
                : 0);
        });
        View::composer([
            'account.partials.institution-sidebar',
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
