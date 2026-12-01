<?php

namespace App\Services;

use App\Models\DevelopmentConnection;
use App\Models\ProviderAppointment;
use App\Models\ProviderInvoice;
use App\Models\ProviderOpportunity;
use App\Models\ProviderPayment;
use App\Models\ProviderProfile;
use App\Models\User;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProviderPortalMetrics
{
    public const PERIODS = [30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last 365 days'];

    /** @return array{period: int, from: CarbonImmutable, until: CarbonImmutable} */
    public function period(Request $request): array
    {
        $period = $request->integer('period', 30);
        $period = array_key_exists($period, self::PERIODS) ? $period : 30;
        $until = CarbonImmutable::today('Africa/Nairobi')->addDay();

        return ['period' => $period, 'from' => $until->subDays($period), 'until' => $until];
    }

    public function opportunities(User $user, ?ProviderProfile $profile): Builder
    {
        if (! $profile || blank($profile->category)) {
            return ProviderOpportunity::query()->whereRaw('1 = 0');
        }

        return ProviderOpportunity::query()->eligible($profile, $user->location);
    }

    /** @return array<string, mixed> */
    public function overview(User $user, ?ProviderProfile $profile, array $period): array
    {
        $matches = DevelopmentConnection::query()->where('provider_profile_id', $profile?->id);
        $opportunities = $this->opportunities($user, $profile)
            ->where(fn (Builder $query) => $query->whereNull('deadline_at')->orWhere('deadline_at', '>', now()))
            ->where('published_at', '>=', $period['from']->utc())->where('published_at', '<', $period['until']->utc());

        return [
            'completion' => ($profile ?? new ProviderProfile)->completion($user),
            'profileViews' => DB::table('provider_profile_views')->where('provider_profile_id', $profile?->id)
                ->where('viewed_on', '>=', $period['from']->toDateString())->where('viewed_on', '<', $period['until']->toDateString())->count(),
            'opportunityCount' => (clone $opportunities)->count(),
            'recentOpportunities' => $opportunities->orderByDesc('published_at')->limit(5)->get(),
            'statusCounts' => (clone $matches)->where('created_at', '>=', $period['from']->utc())
                ->where('created_at', '<', $period['until']->utc())->groupBy('status')->selectRaw('status, COUNT(*) AS total')->pluck('total', 'status'),
            'activeEngagements' => (clone $matches)->whereIn('status', DevelopmentConnection::SCHEDULABLE_STATES)->count(),
            'completedEngagements' => $matches->where('status', 'Completed')->where('engagement_completed_at', '>=', $period['from']->utc())
                ->where('engagement_completed_at', '<', $period['until']->utc())->count(),
        ] + $this->earnings($profile, $period);
    }

    /** @return array<string, mixed> */
    public function earnings(?ProviderProfile $profile, array $period, bool $includeHistory = false): array
    {
        $invoices = ProviderInvoice::query()->where('provider_profile_id', $profile?->id);
        $periodInvoices = (clone $invoices)->where('issued_on', '>=', $period['from']->toDateString())
            ->where('issued_on', '<', $period['until']->toDateString());
        $payments = ProviderPayment::query()->whereHas('invoice', fn (Builder $query) => $query->where('provider_profile_id', $profile?->id))
            ->where('received_at', '>=', $period['from']->utc())->where('received_at', '<', $period['until']->utc());
        $invoiceBalances = (clone $invoices)->leftJoinSub(
            DB::table('provider_payments')->selectRaw('provider_invoice_id, SUM(amount_cents) as settled')->groupBy('provider_invoice_id'),
            'settlements', 'settlements.provider_invoice_id', '=', 'provider_invoices.id',
        )->whereRaw('provider_invoices.amount_cents > COALESCE(settlements.settled, 0)');

        $data = [
            'billedCents' => (int) (clone $periodInvoices)->sum('amount_cents'),
            'paidCents' => (int) $payments->sum('amount_cents'),
            'pendingCents' => (int) (clone $invoiceBalances)
                ->selectRaw('COALESCE(SUM(provider_invoices.amount_cents - COALESCE(settlements.settled, 0)), 0) AS total')->first()->total,
            'overdueCount' => (clone $invoiceBalances)->whereDate('due_on', '<', CarbonImmutable::today('Africa/Nairobi')->toDateString())->count(),
            'earningsTrend' => $this->monthlyTotals($period, fn (CarbonImmutable $from, CarbonImmutable $until): int => (int) (clone $payments)
                ->where('received_at', '>=', $from)->where('received_at', '<', $until)->sum('amount_cents')),
        ];
        if ($includeHistory) {
            $data['invoices'] = $periodInvoices->withSum('payments', 'amount_cents')->orderByDesc('issued_on')->orderByDesc('id')->paginate(12)->withQueryString();
            $data['payments'] = $payments->with('invoice')->orderByDesc('received_at')->orderByDesc('id')->paginate(12, pageName: 'history')->withQueryString();
        }

        return $data;
    }

    /** @return array<string, mixed> */
    public function impact(?ProviderProfile $profile, array $period): array
    {
        $from = $period['from']->utc();
        $until = $period['until']->utc();
        $engagements = DevelopmentConnection::query()->where('provider_profile_id', $profile?->id)
            ->where('status', 'Completed')->where('engagement_completed_at', '>=', $from)->where('engagement_completed_at', '<', $until);
        $sessions = ProviderAppointment::query()->where('provider_profile_id', $profile?->id)
            ->where('status', 'Completed')->where('starts_at', '>=', $from)->where('starts_at', '<', $until);
        $repeatClients = (clone $engagements)->select('user_id')->groupBy('user_id')->havingRaw('COUNT(*) >= 2');
        $rating = (clone $engagements)->avg('client_rating');

        return [
            'impact' => [
                'Completed engagements' => (clone $engagements)->count(),
                'Sessions delivered' => $sessions->count(),
                'Average client rating (out of 5)' => $rating === null ? null : round((float) $rating, 1),
                'Repeat clients' => DB::query()->fromSub($repeatClients, 'repeat_clients')->count(),
            ],
            'topServices' => (clone $sessions)->whereNotNull('service')->groupBy('service')->selectRaw('service, COUNT(*) AS total')->orderByDesc('total')->orderBy('service')->limit(8)->pluck('total', 'service'),
            'sessionTrend' => $this->monthlyTotals($period, fn (CarbonImmutable $from, CarbonImmutable $until): int => (clone $sessions)
                ->where('starts_at', '>=', $from)->where('starts_at', '<', $until)->count()),
        ] + $this->earnings($profile, $period);
    }

    /**
     * @param  Closure(CarbonImmutable, CarbonImmutable): int  $total
     * @return array<string, int>
     */
    private function monthlyTotals(array $period, Closure $total): array
    {
        $trend = [];
        for ($month = $period['from']->startOfMonth(); $month->lt($period['until']); $month = $month->addMonth()) {
            $from = $month->max($period['from']);
            $until = $month->addMonth()->min($period['until']);
            $trend[$month->format('M Y')] = $total($from->utc(), $until->utc());
        }

        return $trend;
    }

    public static function money(int $cents): string
    {
        return 'KSh '.number_format($cents / 100, 2);
    }
}
