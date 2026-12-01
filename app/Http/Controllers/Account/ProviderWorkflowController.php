<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentConnection;
use App\Models\InstitutionConversation;
use App\Models\ProviderAppointment;
use App\Models\ProviderDocument;
use App\Models\ProviderInvoice;
use App\Models\ProviderOpportunity;
use App\Models\ProviderProfile;
use App\Models\User;
use App\Notifications\ProviderActivity;
use App\Services\InstitutionSessions;
use App\Services\ProviderPortalMetrics;
use App\Services\ProviderReportPdf;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProviderWorkflowController extends Controller
{
    public function saveProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $tab = $request->validate(['tab' => ['required', Rule::in(['business', 'services', 'credentials', 'locations', 'team', 'gallery'])]])['tab'];
        $data = $request->validate(match ($tab) {
            'business' => [
                'name' => ['required', 'string', 'max:150'], 'description' => ['required', 'string', 'max:2000'],
                'phone' => ['required', 'string', 'max:30'], 'website' => ['nullable', 'url:http,https', 'max:255'],
                'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
                'is_published' => ['nullable', 'boolean'],
            ],
            'services' => [
                'service' => ['required', 'string', 'max:160'], 'category' => ['required', 'string', 'max:100'],
                'price' => ['nullable', 'decimal:0,2', 'min:0', 'max:1000000'], 'service_active' => ['required', 'boolean'],
                'offerings' => ['nullable', 'array', 'max:8'],
                'offerings.*' => ['array:title,price'],
                'offerings.*.title' => ['nullable', 'required_with:offerings.*.price', 'string', 'max:160'],
                'offerings.*.price' => ['nullable', 'decimal:0,2', 'min:0', 'max:1000000'],
            ],
            'credentials' => [
                'experience' => ['required', 'string', 'max:2000'],
            ],
            'locations' => [
                'location' => ['required', 'string', 'max:100'],
                'delivery_mode' => ['required', Rule::in(ProviderOpportunity::MODES)],
                'locations' => ['nullable', 'string', 'max:800'],
            ],
            'team' => ['team' => ['nullable', 'string', 'max:2000']],
            'gallery' => [
                'photo' => ['required_without:remove', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
                'caption' => ['required_with:photo', 'nullable', 'string', 'max:140'],
                'remove' => ['prohibits:photo', 'nullable', 'uuid'],
            ],
        });

        $path = null;
        $previous = null;
        try {
            DB::transaction(function () use ($request, $user, $tab, $data, &$path, &$previous): void {
                User::query()->lockForUpdate()->findOrFail($user->id);
                $user->providerProfile()->firstOrCreate([], ['status' => 'Pending', 'verification' => 'Not Verified', 'is_published' => false]);
                $profile = $user->providerProfile()->lockForUpdate()->firstOrFail();
                $business = $profile->business ?? [];
                if ($tab === 'business') {
                    abort_if(($data['is_published'] ?? false) && ! $profile->isVerified(), 403);
                    $business = array_replace($business, collect($data)->only(['name', 'description', 'website'])->all());
                    if ($request->hasFile('logo')) {
                        $path = $this->storeProfileImage($request, 'logo', $user);
                        $previous = $business['logo'] ?? null;
                        $business['logo'] = $path;
                    }
                    $user->update(['phone' => $data['phone']]);
                    if (array_key_exists('is_published', $data)) {
                        $profile->is_published = $data['is_published'];
                    }
                } elseif ($tab === 'services') {
                    $offerings = collect($data['offerings'] ?? [])->filter(fn (array $item): bool => filled($item['title'] ?? null))
                        ->map(fn (array $item): array => [
                            'title' => $item['title'],
                            'price_cents' => isset($item['price']) ? (int) round((float) $item['price'] * 100) : null,
                        ])->values()->all();
                    $profile->fill([
                        'service' => $data['service'], 'category' => $data['category'], 'service_active' => $data['service_active'],
                        'services' => [
                            'price_cents' => isset($data['price']) ? (int) round((float) $data['price'] * 100) : null,
                            'offerings' => $offerings,
                        ],
                    ]);
                } elseif ($tab === 'locations') {
                    $user->update(['location' => $data['location']]);
                    $business['locations'] = $data['locations'] ?? null;
                    $business['delivery_mode'] = $data['delivery_mode'];
                } elseif ($tab === 'gallery') {
                    $gallery = $business['gallery'] ?? [];
                    if ($id = ($data['remove'] ?? null)) {
                        abort_unless(isset($gallery[$id]), 404);
                        $previous = $gallery[$id]['path'];
                        unset($gallery[$id]);
                    } else {
                        if (count($gallery) >= 8) {
                            throw ValidationException::withMessages(['photo' => 'Remove a gallery photo before adding another.']);
                        }
                        $path = $this->storeProfileImage($request, 'photo', $user);
                        $gallery[(string) Str::uuid()] = ['path' => $path, 'caption' => $data['caption']];
                    }
                    $business['gallery'] = $gallery;
                } else {
                    $business = array_replace($business, $data);
                }
                $profile->business = $business;
                $profile->save();
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }
        if ($previous && str_starts_with($previous, 'provider-profiles/'.$user->id.'/')) {
            Storage::disk('public')->delete($previous);
        }

        return to_route('account.provider.section', ['section' => 'profile', 'tab' => $tab])->with('status', 'Profile saved.');
    }

    public function preview(Request $request): View
    {
        return view('account.partials.provider-public-preview', ['profile' => $request->user()->providerProfile, 'providerUser' => $request->user()]);
    }

    public function submitVerification(Request $request): RedirectResponse
    {
        $user = $request->user();
        DB::transaction(function () use ($user): void {
            $profile = $user->providerProfile()->lockForUpdate()->first();
            if (! $profile || $profile->completion($user)['percent'] < 100) {
                throw ValidationException::withMessages(['verification' => 'Complete all required profile fields before submitting.']);
            }
            if ($profile->isVerified() || (isset($profile->verification_steps['submitted']) && $profile->verification !== 'Needs information')) {
                return;
            }
            $received = ProviderDocument::query()->whereBelongsTo($user)->whereNull('superseded_at')
                ->whereIn('type', ProviderProfile::REQUIRED_DOCUMENTS)->where('review_status', '!=', 'Rejected')
                ->where(fn (Builder $query) => $query->whereNull('expires_on')->orWhereDate('expires_on', '>=', CarbonImmutable::today('Africa/Nairobi')))
                ->distinct()->pluck('type')->all();
            if (array_diff(ProviderProfile::REQUIRED_DOCUMENTS, $received)) {
                throw ValidationException::withMessages(['verification' => 'Upload current identity and qualification documents.']);
            }
            $profile->update([
                'verification_steps' => array_replace($profile->verification_steps ?? [], ['submitted' => now()->toIso8601String()]),
                'verification' => 'Under Review', 'status' => 'Pending',
            ]);
        });

        return back()->with('status', 'Verification information submitted.');
    }

    public function opportunity(Request $request, ProviderOpportunity $opportunity, ProviderPortalMetrics $metrics): View
    {
        $user = $request->user();
        $application = $opportunity->applications()->where('provider_profile_id', $user->providerProfile?->id)->first();
        abort_unless($application || $metrics->opportunities($user, $user->providerProfile)->whereKey($opportunity)->exists(), 404);

        return view('account.provider-detail', ['section' => 'opportunity', 'user' => $user, 'opportunity' => $opportunity, 'application' => $application]);
    }

    public function apply(Request $request, ProviderOpportunity $opportunity, ProviderPortalMetrics $metrics): RedirectResponse
    {
        $data = $request->validate(['statement' => ['required', 'string', 'min:20', 'max:3000']]);
        $user = $request->user();
        $created = DB::transaction(function () use ($user, $data, $opportunity, $metrics): bool {
            $profile = $user->providerProfile()->lockForUpdate()->first();
            abort_unless($profile?->isVerified(), 403);
            $opportunity = ProviderOpportunity::query()->lockForUpdate()->findOrFail($opportunity->id);
            $application = $opportunity->applications()->where('provider_profile_id', $profile->id)->first();
            if ($application) {
                return false;
            }
            abort_unless($metrics->opportunities($user, $profile)->whereKey($opportunity)->exists(), 404);
            if (! $opportunity->isOpen()) {
                throw ValidationException::withMessages(['statement' => 'The application deadline has passed.']);
            }
            $opportunity->applications()->create(['provider_profile_id' => $profile->id, 'statement' => $data['statement']]);

            return true;
        }, attempts: 3);

        return to_route('account.provider.opportunities.show', $opportunity)
            ->with('status', $created ? 'Application submitted.' : 'Your application is already on file.');
    }

    public function matchAction(Request $request, int $connection): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['save', 'unsave', 'decline', 'accept', 'active', 'hold', 'complete', 'cancel'])],
            'scope' => ['required_if:action,accept', 'nullable', 'string', 'max:2000'],
        ]);
        $user = $request->user();
        DB::transaction(function () use ($user, $connection, $data): void {
            $profile = $user->providerProfile()->lockForUpdate()->first();
            abort_unless($profile, 404);
            $record = $this->connections($user)->lockForUpdate()->findOrFail($connection);
            if (in_array($data['action'], ['save', 'unsave'], true)) {
                $record->update(['provider_saved_at' => $data['action'] === 'save' ? now() : null]);

                return;
            }
            [$status, $allowed] = match ($data['action']) {
                'accept' => ['Accepted', ['Requested']],
                'decline' => ['Declined', ['Requested']],
                'active' => ['Active', ['Accepted', 'Upcoming', 'On Hold']],
                'hold' => ['On Hold', DevelopmentConnection::SCHEDULABLE_STATES],
                'complete' => ['Completed', ['Active', 'In Progress']],
                'cancel' => ['Cancelled', [...DevelopmentConnection::SCHEDULABLE_STATES, 'On Hold']],
            };
            if ($record->status === $status) {
                return;
            }
            abort_unless(in_array($record->status, $allowed, true), 409);
            if ($status === 'Accepted') {
                abort_unless($profile->isVerified(), 403);
                $record->fill(['engagement_scope' => $data['scope'], 'engagement_started_at' => now()]);
            }
            if ($status === 'Completed') {
                if ($record->appointments()->where('status', 'Scheduled')->exists()) {
                    throw ValidationException::withMessages(['action' => 'Complete or cancel the remaining scheduled sessions first.']);
                }
                $record->engagement_completed_at = now();
            }
            if ($status === 'Cancelled') {
                $record->appointments()->where('status', 'Scheduled')->update(['status' => 'Cancelled']);
            }
            $record->update(['status' => $status]);
        }, attempts: 3);

        return back()->with('status', 'Connection updated.');
    }

    public function engagement(Request $request, int $connection): View
    {
        $user = $request->user();
        $engagement = $this->connections($user)->whereIn('status', DevelopmentConnection::ENGAGEMENT_STATES)
            ->with(['client:id,name', 'providerApplications.opportunity'])
            ->withCount([
                'appointments as completed_sessions_count' => fn ($query) => $query->where('status', 'Completed'),
                'appointments as planned_sessions_count' => fn ($query) => $query->where('status', '!=', 'Cancelled'),
            ])
            ->findOrFail($connection);
        $sessions = $engagement->appointments()->orderBy('starts_at')->paginate(12);

        return view('account.provider-detail', compact('user', 'engagement', 'sessions') + ['section' => 'engagement']);
    }

    public function conversation(Request $request, int $connection): RedirectResponse
    {
        $user = $request->user();
        $engagement = $this->connections($user)->whereIn('status', DevelopmentConnection::ENGAGEMENT_STATES)->findOrFail($connection);
        $thread = InstitutionConversation::query()->firstOrCreate(['institution_id' => $engagement->user_id, 'recipient_id' => $user->id]);

        return to_route('account.provider.section', ['section' => 'messages', 'thread' => $thread->id]);
    }

    public function appointment(Request $request, ?int $appointment = null): View
    {
        $user = $request->user();
        $record = $appointment === null ? null : $this->appointments($user)->findOrFail($appointment);
        $engagements = $this->connections($user)->whereIn('status', DevelopmentConnection::SCHEDULABLE_STATES)->with('client:id,name')->latest()->get();
        $services = $user->providerProfile ? $this->serviceNames($user->providerProfile) : [];
        if ($record?->service && ! in_array($record->service, $services, true)) {
            $services[] = $record->service;
        }

        return view('account.provider-detail', compact('user', 'record', 'engagements', 'services') + ['section' => 'appointment']);
    }

    public function saveAppointment(Request $request, ?int $appointment = null): RedirectResponse
    {
        $data = $request->validate([
            'development_connection_id' => [$appointment === null ? 'required' : 'prohibited', 'integer'],
            'title' => ['required', 'string', 'max:150'],
            'service' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            'delivery_mode' => ['required', Rule::in(ProviderOpportunity::MODES)],
            'venue' => ['required', 'string', 'max:255'],
        ]);
        if ($data['delivery_mode'] === 'Online') {
            $request->validate(['venue' => ['url:https']]);
        }
        $starts = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['starts_at'], 'Africa/Nairobi')->utc();
        $ends = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['ends_at'], 'Africa/Nairobi')->utc();
        if ($starts->lte(now()) || $ends->gt($starts->addDay())) {
            throw ValidationException::withMessages(['starts_at' => 'Choose a future time and a session duration of at most 24 hours.']);
        }

        $user = $request->user();
        DB::transaction(function () use ($user, $data, $appointment, $starts, $ends): void {
            $profile = $user->providerProfile()->lockForUpdate()->first();
            abort_unless($profile, 404);
            $record = $appointment === null ? null : $this->appointments($user)->lockForUpdate()->findOrFail($appointment);
            abort_if($record && $record->status !== 'Scheduled', 409);
            $engagement = $this->connections($user)->whereIn('status', DevelopmentConnection::SCHEDULABLE_STATES)
                ->lockForUpdate()->findOrFail($record?->development_connection_id ?? $data['development_connection_id']);
            User::query()->lockForUpdate()->findOrFail($engagement->user_id);
            $conflict = ProviderAppointment::query()
                ->where(fn (Builder $query) => $query->where('provider_profile_id', $profile->id)
                    ->orWhereHas('engagement', fn (Builder $query) => $query->where('user_id', $engagement->user_id)))
                ->where('starts_at', '<', $ends)->where('ends_at', '>', $starts)->where('status', 'Scheduled')
                ->when($record, fn (Builder $query) => $query->whereKeyNot($record))
                ->lockForUpdate()->first(['id']);
            if ($conflict) {
                throw ValidationException::withMessages(['starts_at' => 'The provider or client already has a session at that time.']);
            }
            $service = $data['service'] ?? $record?->service ?? $profile->service;
            if ($service !== $record?->service && ! in_array($service, $this->serviceNames($profile), true)) {
                throw ValidationException::withMessages(['service' => 'Choose one of your listed services.']);
            }
            $values = [
                'title' => $data['title'], 'service' => $service, 'starts_at' => $starts, 'ends_at' => $ends,
                'delivery_mode' => $data['delivery_mode'], 'venue' => $data['venue'],
            ];
            if ($record) {
                $record->update($values);
            } else {
                $engagement->appointments()->create($values + ['provider_profile_id' => $profile->id]);
            }
        }, attempts: 3);

        return to_route('account.provider.section', 'appointments')->with('status', 'Appointment saved.');
    }

    public function appointmentStatus(Request $request, int $appointment): RedirectResponse
    {
        $status = $request->validate(['status' => ['required', Rule::in(['Cancelled', 'Completed'])]])['status'];
        $user = $request->user();
        DB::transaction(function () use ($user, $status, $appointment): void {
            $user->providerProfile()->lockForUpdate()->firstOrFail();
            $record = $this->appointments($user)->lockForUpdate()->findOrFail($appointment);
            if ($record->status === $status) {
                return;
            }
            abort_unless($record->status === 'Scheduled', 409);
            if ($status === 'Completed' && $record->ends_at->isFuture()) {
                throw ValidationException::withMessages(['status' => 'A session can be completed after it ends.']);
            }
            $record->update(['status' => $status]);
        }, attempts: 3);

        return back()->with('status', 'Appointment updated.');
    }

    public function invoice(Request $request, int $invoice): View
    {
        $user = $request->user();
        $record = $this->ownedInvoice($user, $invoice);

        return view('account.provider-detail', compact('user', 'record') + ['section' => 'invoice']);
    }

    public function invoicePdf(Request $request, int $invoice, ProviderReportPdf $pdf): Response
    {
        $record = $this->ownedInvoice($request->user(), $invoice);
        $lines = [
            'VALYNK Provider Invoice '.$record->reference, 'Client: '.$record->client, 'Issued: '.$record->issued_on->toDateString(),
            'Due: '.$record->due_on->toDateString(), $record->description, 'Amount: '.ProviderPortalMetrics::money($record->amount_cents),
            'Paid: '.ProviderPortalMetrics::money($record->paidCents()), 'Balance: '.ProviderPortalMetrics::money($record->balanceCents()),
            'Status: '.$record->paymentStatus(), '',
        ];
        foreach ($record->payments as $payment) {
            $lines[] = $payment->reference.' · '.$payment->method.' · '.ProviderPortalMetrics::money($payment->amount_cents);
        }

        return $pdf->download('VALYNK-invoice-'.$record->id.'.pdf', $lines);
    }

    public function markRead(Request $request, ?string $notification = null): RedirectResponse
    {
        $query = $request->user()->notifications()->where('type', ProviderActivity::class);
        if ($notification !== null) {
            $query->findOrFail($notification)->markAsRead();
        } else {
            $query->whereNull('read_at')->update(['read_at' => now()]);
        }

        return back()->with('status', 'Notifications marked as read.');
    }

    public function reportCsv(Request $request, ProviderPortalMetrics $metrics): StreamedResponse
    {
        $period = $metrics->period($request);
        $data = $metrics->impact($request->user()->providerProfile, $period);

        return response()->streamDownload(function () use ($data, $period): void {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Period', $period['from']->toDateString(), $period['until']->subDay()->toDateString()], escape: '');
            fputcsv($file, ['Metric', 'Value'], escape: '');
            foreach ($data['impact'] as $name => $value) {
                fputcsv($file, [$name, $value ?? 'No feedback recorded'], escape: '');
            }
            fputcsv($file, ['Payments received (KSh)', number_format($data['paidCents'] / 100, 2, '.', '')], escape: '');
            fputcsv($file, ['Month', 'Payments received (KSh)', 'Sessions delivered'], escape: '');
            foreach ($data['earningsTrend'] as $month => $value) {
                fputcsv($file, [$month, number_format($value / 100, 2, '.', ''), $data['sessionTrend'][$month]], escape: '');
            }
            fputcsv($file, ['Top service', 'Sessions delivered'], escape: '');
            foreach ($data['topServices'] as $name => $value) {
                $name = preg_match('/^[\s]*[=+\-@]/u', $name) ? "'".$name : $name;
                fputcsv($file, [$name, $value], escape: '');
            }
            fclose($file);
        }, 'VALYNK-provider-impact.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }

    public function settings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login_alerts' => ['required', 'boolean'],
            'show_gallery' => ['required', 'boolean'],
        ]);
        $user = $request->user();
        DB::transaction(function () use ($user, $data): void {
            User::query()->lockForUpdate()->findOrFail($user->id);
            $user->providerProfile()->firstOrCreate([], ['status' => 'Pending', 'verification' => 'Not Verified', 'is_published' => false]);
            $profile = $user->providerProfile()->lockForUpdate()->firstOrFail();
            $profile->update(['business' => array_replace($profile->business ?? [], $data)]);
        });

        return back()->with('status', 'Preferences saved.');
    }

    public function revoke(Request $request, InstitutionSessions $sessions, ?string $handle = null): RedirectResponse
    {
        abort_unless($sessions->available(), 409);
        if ($handle !== null) {
            abort_unless($sessions->revoke($request, $handle), 404);
        } else {
            $sessions->revokeOthers($request);
            $request->session()->regenerate(true);
        }

        return back()->with('status', 'Sessions updated.');
    }

    public function password(Request $request, InstitutionSessions $sessions): RedirectResponse
    {
        $password = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ])['password'];
        DB::transaction(function () use ($request, $sessions, $password): void {
            $request->user()->update(['password' => $password]);
            $sessions->revokeOthers($request);
        });
        $request->session()->regenerate(true);

        return back()->with('status', 'Password updated.');
    }

    /** @return list<string> */
    private function serviceNames(ProviderProfile $profile): array
    {
        return array_values(array_unique(array_filter([$profile->service, ...array_column($profile->services['offerings'] ?? [], 'title')])));
    }

    private function storeProfileImage(Request $request, string $field, User $user): string
    {
        $path = $request->file($field)->store('provider-profiles/'.$user->id, 'public');
        if (! $path) {
            throw ValidationException::withMessages([$field => 'The image could not be saved.']);
        }

        return $path;
    }

    private function ownedInvoice(User $user, int $invoice): ProviderInvoice
    {
        return ProviderInvoice::query()->where('provider_profile_id', $user->providerProfile?->id)
            ->with(['payments' => fn ($query) => $query->orderByDesc('received_at')])->findOrFail($invoice);
    }

    private function connections(User $user): Builder
    {
        return DevelopmentConnection::query()->where('provider_profile_id', $user->providerProfile?->id);
    }

    private function appointments(User $user): Builder
    {
        return ProviderAppointment::query()->where('provider_profile_id', $user->providerProfile?->id);
    }
}
