<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentConnection;
use App\Models\ProviderDocument;
use App\Models\ProviderProfile;
use App\Models\SitePage;
use App\Models\SupportMessage;
use App\Models\User;
use App\Services\SolutionCatalog;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProviderPortalController extends Controller
{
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

    public function section(Request $request, string $section): View
    {
        $user = $this->provider($request);
        $profile = $user->providerProfile;

        $data = match ($section) {
            'opportunities', 'matches', 'engagements' => $this->requestList($request, $profile, $section),
            'appointments' => ['month' => $this->calendarMonth($request)],
            'documents' => [
                'documents' => ProviderDocument::query()->whereBelongsTo($user)->latest()->orderByDesc('id')->paginate(12),
                'documentTypes' => ProviderDocument::TYPES,
                'uploadLimitKb' => $this->uploadLimitKb(),
            ],
            'notifications' => ['notifications' => $this->activity($user, $profile)],
            'reports' => [
                'statusCounts' => $this->connections($profile)->selectRaw('status, COUNT(*) as total')
                    ->groupBy('status')->orderByDesc('total')->pluck('total', 'status'),
            ],
            default => [],
        };

        return view('account.provider-portal', compact('user', 'profile', 'section') + $data);
    }

    public function evidence(Request $request, int $connection): View
    {
        $user = $this->provider($request);
        $profile = $user->providerProfile;
        $match = $this->connections($profile)->findOrFail($connection, ['id', 'status', 'created_at']);

        return view('account.provider-portal', compact('user', 'profile', 'match') + ['section' => 'evidence']);
    }

    public function downloadEvidence(Request $request, int $connection): StreamedResponse
    {
        $user = $this->provider($request);
        $profile = $user->providerProfile;
        $match = $this->connections($profile)->findOrFail($connection, ['id', 'status', 'created_at']);

        return response()->streamDownload(function () use ($match, $profile): void {
            echo implode("\n", [
                'VALYNK Match Evidence Report',
                'Request #'.$match->id,
                'Received: '.$match->created_at->timezone('Africa/Nairobi')->format('d M Y, H:i').' EAT',
                'Status: '.$match->status,
                'Current profile service: '.($profile->service ?: 'Unspecified'),
                'Current profile category: '.($profile->category ?: 'Unspecified'),
                '',
                'Source: A family selected this provider profile and submitted a connection request.',
                'A compatibility score was not recorded for this request.',
            ])."\n";
        }, "VALYNK-match-{$match->id}.txt", ['Content-Type' => 'text/plain; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }

    public function storeDocument(Request $request): RedirectResponse
    {
        $user = $this->provider($request);
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(ProviderDocument::TYPES))],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png', 'max:'.$this->uploadLimitKb()],
        ]);

        $file = $data['document'];
        $path = $file->store('provider-documents/'.$user->id, 'local');

        if ($path === false) {
            return back()->withErrors(['document' => 'The file could not be saved. Please try again.'])->withInput();
        }

        try {
            ProviderDocument::query()->create([
                'user_id' => $user->id,
                'type' => $data['type'],
                'name' => mb_substr($file->getClientOriginalName(), 0, 255),
                'path' => $path,
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return to_route('account.provider.section', 'documents')->with('status', 'Document uploaded.');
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
        $user = $request->user();
        abort_unless($user->account_type === 'Provider' && ! $user->is_admin, 403);

        return $user;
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
        if ($section === 'engagements') {
            $query->whereIn('status', ['Accepted', 'Active', 'In Progress', 'On Hold', 'Completed', 'Cancelled']);
        }

        $statuses = (clone $query)->selectRaw('status, COUNT(*) as total')->groupBy('status')->orderBy('status')->pluck('total', 'status');
        $status = $request->query('status');
        $status = is_string($status) && $statuses->has($status) ? $status : '';
        $reference = $request->query('reference');
        $reference = is_string($reference) ? mb_substr(trim($reference), 0, 24) : '';
        $requestId = filter_var(ltrim($reference, '#'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return [
            'statuses' => $statuses,
            'status' => $status,
            'reference' => $reference,
            'connections' => $query->when($status !== '', fn (Builder $query) => $query->where('status', $status))
                ->when($reference !== '', fn (Builder $query) => $query->where('id', $requestId ?: 0))
                ->latest()->orderByDesc('id')->paginate(10, ['id', 'status', 'created_at'])
                ->appends(array_filter(compact('reference', 'status'), fn (string $value): bool => $value !== '')),
        ];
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

    private function calendarMonth(Request $request): CarbonImmutable
    {
        $month = $request->query('month');

        return is_string($month) && preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/D', $month)
            ? CarbonImmutable::createFromFormat('!Y-m', $month, 'Africa/Nairobi')
            : CarbonImmutable::now('Africa/Nairobi')->startOfMonth();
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
