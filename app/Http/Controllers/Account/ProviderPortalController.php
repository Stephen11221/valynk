<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentConnection;
use App\Models\ProviderAppointment;
use App\Models\ProviderDocument;
use App\Models\ProviderOpportunity;
use App\Models\ProviderProfile;
use App\Models\SitePage;
use App\Models\SupportMessage;
use App\Models\User;
use App\Notifications\ProviderActivity;
use App\Services\InstitutionSessions;
use App\Services\ProviderPortalMetrics;
use App\Services\ProviderReportPdf;
use App\Services\SolutionCatalog;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProviderPortalController extends Controller
{
    public function __construct(private ProviderPortalMetrics $metrics) {}

    public function overview(Request $request): View
    {
        $user = $this->provider($request)->load('providerProfile');
        $profile = $user->providerProfile;
        $period = $this->metrics->period($request);

        return view('account.provider-dashboard', compact('user', 'profile', 'period') + $this->metrics->overview($user, $profile, $period));
    }

    public function solutions(Request $request): View
    {
        $user = $this->provider($request);
        $solutionsPage = SitePage::query()->firstWhere('slug', 'solutions');
        $solutions = array_reverse(array_filter(
            $solutionsPage?->content['solutions'] ?? [],
            fn (array $solution): bool => ($solution['provider_user_id'] ?? null) === $user->id,
        ), true);
        $catalogPublished = $solutionsPage?->is_published ?? false;

        return view('account.provider-solutions', compact('user', 'solutions', 'catalogPublished'));
    }

    public function createSolution(Request $request): View
    {
        $user = $this->provider($request);

        return view('account.provider-solution-create', compact('user'));
    }

    public function storeSolution(Request $request, SolutionCatalog $catalog): RedirectResponse
    {
        $provider = $this->provider($request);
        $catalog->save($request, providerUserId: $provider->id);

        return redirect()->route('account.provider.solutions.index')->with('status', 'Solution submitted for review.');
    }

    public function section(Request $request, string $section, InstitutionInboxController $inbox, InstitutionSessions $sessions): View|RedirectResponse
    {
        $user = $this->provider($request)->load('providerProfile');
        $profile = $user->providerProfile;
        if ($section === 'messages') {
            return $inbox->index($request);
        }
        $period = $this->metrics->period($request);
        $data = match ($section) {
            'profile' => [
                'tab' => $request->validate(['tab' => ['nullable', Rule::in(['business', 'services', 'credentials', 'locations', 'team', 'gallery'])]])['tab'] ?? 'business',
                'completion' => ($profile ?? new ProviderProfile)->completion($user),
            ],
            'verification' => [
                'completion' => ($profile ?? new ProviderProfile)->completion($user),
                'documents' => ProviderDocument::query()->whereBelongsTo($user)->whereNull('superseded_at')->whereIn('type', [...ProviderProfile::REQUIRED_DOCUMENTS, 'certificate'])->latest('id')->get()->groupBy('type'),
            ],
            'opportunities' => $this->opportunities($request, $user, $profile) + $this->requestList($request, $profile, $section),
            'matches', 'engagements' => $this->requestList($request, $profile, $section),
            'appointments' => $this->calendar($request, $profile),
            'earnings' => $this->metrics->earnings($profile, $period, includeHistory: true),
            'documents' => [
                'documents' => ProviderDocument::query()->whereBelongsTo($user)->latest('id')->paginate(12),
                'documentTypes' => ProviderDocument::TYPES,
                'uploadLimitKb' => $this->uploadLimitKb(),
            ],
            'notifications' => [
                'alerts' => $user->notifications()->where('type', ProviderActivity::class)->paginate(15),
                'legacyAlerts' => $this->activity($user, $profile),
            ],
            'reports' => $this->metrics->impact($profile, $period),
            'settings' => ['sessionsAvailable' => $sessions->available(), 'sessions' => $sessions->list($request)],
        };

        return view('account.provider-portal', compact('user', 'profile', 'section', 'period') + $data);
    }

    public function evidence(Request $request, int $connection): View
    {
        $user = $this->provider($request);
        $profile = $user->providerProfile;
        $match = $this->connections($profile)->findOrFail($connection);
        $evidence = $this->evidenceSections($match, $profile);

        return view('account.provider-portal', compact('user', 'profile', 'match', 'evidence') + ['section' => 'evidence']);
    }

    public function downloadEvidence(Request $request, int $connection, ProviderReportPdf $pdf): Response
    {
        $profile = $this->provider($request)->providerProfile;
        $match = $this->connections($profile)->findOrFail($connection);
        $lines = ['VALYNK Match Evidence Report', 'Request #'.$match->id];
        foreach ($this->evidenceSections($match, $profile) as $label => $content) {
            $lines[] = '';
            $lines[] = $label;
            array_push($lines, ...$content);
        }

        return $pdf->download("VALYNK-match-{$match->id}.pdf", $lines);
    }

    /** @return array<string, list<string>> */
    private function evidenceSections(DevelopmentConnection $match, ProviderProfile $profile): array
    {
        $saved = $match->match_evidence ?? [];
        $sections = [
            'Opportunity summary' => [
                'Status: '.$match->status,
                'Received: '.$match->created_at->timezone('Africa/Nairobi')->format('d M Y, H:i').' EAT',
                'Service: '.($saved['service'] ?? $profile->service ?? 'Unspecified'),
                'Category: '.($saved['category'] ?? $profile->category ?? 'Unspecified'),
                'Delivery location: '.($saved['location'] ?? 'Not recorded'),
                $saved['source'] ?? 'A family selected this provider profile and submitted a connection request.',
            ],
            'Overall score' => [
                isset($saved['score'], $saved['maximum']) ? sprintf('%d of %d relevance keywords matched', $saved['score'], $saved['maximum']) : 'A compatibility score was not recorded for this request.',
            ],
            'Why this service is relevant' => [
                empty($saved['keywords']) ? 'Service-fit evidence was not recorded.' : 'Matched service keywords: '.implode(', ', $saved['keywords']).'.',
            ],
            'Why this provider qualifies' => [$saved['qualification'] ?? 'Qualification evidence was not recorded when this request was saved.'],
            'Matching criteria' => [],
            'Recommendation' => [$saved['recommendation'] ?? 'Discuss the scope, availability and suitability before scheduling a session.'],
        ];
        foreach (['expertise' => 'Subject expertise', 'experience' => 'Experience', 'age_group' => 'Age group fit', 'location' => 'Location', 'past_performance' => 'Past performance'] as $key => $label) {
            $sections['Matching criteria'][] = $label.': '.($saved['criteria'][$key] ?? 'Not recorded');
        }

        return $sections;
    }

    public function storeDocument(Request $request, ?int $document = null): RedirectResponse
    {
        $user = $this->provider($request);
        $ownedDocuments = ProviderDocument::query()->whereBelongsTo($user);
        $previous = $document === null ? null : (clone $ownedDocuments)->findOrFail($document);
        abort_if($previous?->type === 'certificate', 403);
        $data = $request->validate([
            'type' => [$previous ? 'prohibited' : 'required', 'string', Rule::in(array_diff(array_keys(ProviderDocument::TYPES), ['certificate']))],
            'expires_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.CarbonImmutable::today('Africa/Nairobi')->toDateString()],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png', 'max:'.$this->uploadLimitKb()],
        ]);

        $file = $data['document'];
        $path = $file->store('provider-documents/'.$user->id, 'local');
        if ($path === false) {
            throw ValidationException::withMessages(['document' => 'The file could not be saved. Please try again.']);
        }

        try {
            DB::transaction(function () use ($user, $ownedDocuments, $previous, $file, $data, $path): void {
                $user->providerProfile()->lockForUpdate()->first();
                if ($previous) {
                    $current = (clone $ownedDocuments)->whereNull('superseded_at')->lockForUpdate()->findOrFail($previous->id);
                    $current->update(['superseded_at' => now()]);
                }
                ProviderDocument::query()->create([
                    'user_id' => $user->id,
                    'type' => $previous?->type ?? $data['type'],
                    'name' => mb_substr(preg_replace('/[\r\n]/', '', $file->getClientOriginalName()), 0, 255),
                    'path' => $path,
                    'expires_on' => $data['expires_on'] ?? null,
                    'supersedes_id' => $previous?->id,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return to_route('account.provider.section', 'documents')->with('status', $previous ? 'Replacement uploaded for review.' : 'Document uploaded.');
    }

    public function downloadDocument(Request $request, int $document): StreamedResponse
    {
        $user = $this->provider($request);
        $file = ProviderDocument::query()->whereBelongsTo($user)->findOrFail($document);
        abort_unless(Storage::disk('local')->exists($file->path), 404);

        return Storage::disk('local')->download($file->path, 'valynk-document-'.$file->id.'.'.pathinfo($file->path, PATHINFO_EXTENSION), [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function provider(Request $request): User
    {
        abort_unless($request->user()->can('manage-provider'), 403);

        return $request->user();
    }

    /** @return Builder<DevelopmentConnection> */
    private function connections(?ProviderProfile $profile): Builder
    {
        return DevelopmentConnection::query()->where('provider_profile_id', $profile?->id);
    }

    /** @return array<string, mixed> */
    private function requestList(Request $request, ?ProviderProfile $profile, string $section): array
    {
        $query = $this->connections($profile);
        if ($section !== 'opportunities') {
            $query->with('client:id,name');
        }
        if ($section === 'engagements') {
            $query->whereIn('status', DevelopmentConnection::ENGAGEMENT_STATES)
                ->withCount(['appointments as completed_sessions_count' => fn ($query) => $query->where('status', 'Completed')])
                ->with(['client:id,name', 'appointments' => fn ($query) => $query->where('status', 'Scheduled')->where('starts_at', '>=', now())->orderBy('starts_at')->limit(1)]);
        }

        $statuses = (clone $query)->select('status')->selectRaw('COUNT(*) as total')->groupBy('status')->orderBy('status')->pluck('total', 'status');
        if ($section === 'engagements') {
            $statuses = collect(array_fill_keys(DevelopmentConnection::ENGAGEMENT_STATES, 0))->replace($statuses);
        }
        $status = $request->query('status');
        $status = is_string($status) && ($statuses->has($status) || ($section === 'matches' && $status === 'Saved')) ? $status : '';
        $reference = $request->query('reference');
        $reference = is_string($reference) ? mb_substr(trim($reference), 0, 100) : '';
        $requestId = filter_var(ltrim($reference, '#'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return [
            'statuses' => $statuses,
            'status' => $status,
            'reference' => $reference,
            'connections' => $query->when($status === 'Saved', fn (Builder $query) => $query->whereNotNull('provider_saved_at'))
                ->when($status !== '' && $status !== 'Saved', fn (Builder $query) => $query->where('status', $status))
                ->when($reference !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($requestId, $reference, $section): void {
                    $query->where('id', $requestId ?: 0);
                    if ($section !== 'opportunities') {
                        $query->orWhere(fn (Builder $query) => $query->whereIn('status', DevelopmentConnection::ENGAGEMENT_STATES)
                            ->whereHas('client', fn (Builder $query) => $query->whereLike('name', '%'.$reference.'%')));
                    }
                }))->latest()->orderByDesc('id')->paginate(10, pageName: 'connections')->withQueryString(),
        ];
    }

    /** @return array<string, mixed> */
    private function opportunities(Request $request, User $user, ?ProviderProfile $profile): array
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'], 'category' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:100'], 'tab' => ['nullable', Rule::in(['open', 'applied', 'closed'])],
        ]);
        $tab = $filters['tab'] ?? 'open';
        $byProvider = fn ($query) => $query->where('provider_profile_id', $profile?->id);
        $base = $tab === 'applied'
            ? ProviderOpportunity::query()->whereHas('applications', $byProvider)
            : $this->metrics->opportunities($user, $profile);
        if ($tab === 'closed') {
            $base->where('deadline_at', '<=', now());
        } elseif ($tab === 'open') {
            $base->where(fn (Builder $query) => $query->whereNull('deadline_at')->orWhere('deadline_at', '>', now()));
        }

        return [
            'filters' => $filters,
            'opportunityTab' => $tab,
            'opportunities' => $base->with(['applications' => $byProvider])
                ->when($filters['q'] ?? null, fn (Builder $query, string $term) => $query->where(fn (Builder $query) => $query
                    ->whereLike('title', '%'.$term.'%')->orWhereLike('organisation', '%'.$term.'%')))
                ->when($filters['category'] ?? null, fn (Builder $query, string $category) => $query->whereLike('category', '%'.$category.'%'))
                ->when($filters['location'] ?? null, fn (Builder $query, string $location) => $query->whereLike('location', '%'.$location.'%'))
                ->orderByDesc('published_at')->orderByDesc('id')->paginate(10)->withQueryString(),
        ];
    }

    /** @return array<string, mixed> */
    private function calendar(Request $request, ?ProviderProfile $profile): array
    {
        $filters = $request->validate([
            'view' => ['nullable', Rule::in(['month', 'week', 'agenda'])],
            'month' => ['nullable', 'date_format:Y-m'], 'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $view = $filters['view'] ?? 'month';
        $date = CarbonImmutable::parse($filters['date'] ?? (isset($filters['month']) ? $filters['month'].'-01' : 'today'), 'Africa/Nairobi');
        $from = match ($view) {
            'month' => $date->startOfMonth(),
            'week' => $date->startOfWeek(CarbonInterface::MONDAY),
            'agenda' => $date->startOfDay(),
        };
        $until = match ($view) {
            'month' => $from->addMonth(), 'week' => $from->addWeek(), 'agenda' => $from->addDays(30),
        };
        $query = ProviderAppointment::query()->where('provider_profile_id', $profile?->id)
            ->with('engagement.client:id,name')->orderBy('starts_at')->orderBy('id');
        $sessions = (clone $query)->where('starts_at', '>=', $from->utc())->where('starts_at', '<', $until->utc())->get();
        $upcoming = $query->where('status', 'Scheduled')->where('starts_at', '>=', now())->limit(5)->get();
        $previous = match ($view) {
            'month' => $from->subMonth(), 'week' => $from->subWeek(), 'agenda' => $from->subDays(30),
        };

        return compact('view', 'from', 'until', 'sessions', 'upcoming', 'previous', 'date');
    }

    private function uploadLimitKb(): int
    {
        $limits = [5120];
        foreach (['upload_max_filesize', 'post_max_size'] as $setting) {
            $bytes = ini_parse_quantity((string) ini_get($setting));
            if ($bytes > 0) {
                $limits[] = max(1, (int) floor($bytes / 1024) - ($setting === 'post_max_size' ? 64 : 0));
            }
        }

        return min($limits);
    }

    /** @return Collection<int, array{label: string, time: Carbon, url: string, icon: string}> */
    private function activity(User $user, ?ProviderProfile $profile): Collection
    {
        $activity = $this->connections($profile)->latest()->orderByDesc('id')->limit(10)->get()
            ->map(fn (DevelopmentConnection $connection): array => [
                'label' => 'Match request #'.$connection->id.' received',
                'time' => $connection->created_at,
                'url' => route('account.provider.evidence', $connection),
                'icon' => 'link',
            ]);

        $replies = $user->supportMessages()->where('sender_id', '!=', $user->id)->latest()->orderByDesc('id')->limit(10)->get()
            ->map(fn (SupportMessage $message): array => [
                'label' => 'VALYNK support replied',
                'time' => $message->created_at,
                'url' => route('account.provider.section', 'messages'),
                'icon' => 'comment',
            ]);

        return $activity->concat($replies)->sortByDesc('time')->take(15)->values();
    }
}
