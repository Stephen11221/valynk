<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentConnection;
use App\Models\ProviderApplication;
use App\Models\ProviderDocument;
use App\Models\ProviderInvoice;
use App\Models\ProviderOpportunity;
use App\Models\ProviderPayment;
use App\Models\ProviderProfile;
use App\Models\User;
use App\Notifications\ProviderActivity;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProviderWorkflowController extends Controller
{
    public function index(User $provider): View
    {
        abort_unless($provider->account_type === 'Provider' && ! $provider->is_admin, 404);
        $profile = $provider->providerProfile;
        $documents = ProviderDocument::query()->whereBelongsTo($provider, 'user')->latest('id')->paginate(12, pageName: 'documents');
        $applications = ProviderApplication::query()->where('provider_profile_id', $profile?->id)->with('opportunity')->latest('id')->paginate(12, pageName: 'applications');
        $opportunities = ProviderOpportunity::query()->latest('id')->limit(10)->get();
        $invoices = ProviderInvoice::query()->where('provider_profile_id', $profile?->id)->withSum('payments', 'amount_cents')->latest('id')->paginate(12, pageName: 'invoices');
        $engagements = DevelopmentConnection::query()->where('provider_profile_id', $profile?->id)
            ->whereIn('status', DevelopmentConnection::ENGAGEMENT_STATES)->latest('id')->get(['id', 'status', 'client_rating']);

        return view('admin.provider-workflows', compact('provider', 'profile', 'documents', 'applications', 'opportunities', 'invoices', 'engagements'));
    }

    public function review(Request $request, User $provider): RedirectResponse
    {
        $data = $request->validate([
            'step' => ['required', Rule::in(['documents', 'call', 'review', 'approved', 'needs-information'])],
            'feedback' => ['nullable', 'required_if:step,needs-information', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($provider, $data): void {
            $profile = $this->profile($provider, lock: true);
            $steps = $profile->verification_steps ?? [];
            $step = $data['step'];
            if ($step === 'approved' && $profile->isVerified() && isset($steps['approved'])) {
                return;
            }
            abort_unless(isset($steps['submitted']) && ! $profile->isVerified(), 409);

            if ($step === 'needs-information') {
                $profile->update(['status' => 'Pending', 'verification' => 'Needs information', 'verification_feedback' => $data['feedback']]);
            } else {
                abort_unless($profile->verification === 'Under Review', 409);
                $previousStep = ['documents' => 'submitted', 'call' => 'documents', 'review' => 'call', 'approved' => 'review'][$step];
                abort_unless(isset($steps[$previousStep]), 409);
                if (isset($steps[$step])) {
                    return;
                }
                if (in_array($step, ['documents', 'approved'], true)) {
                    $reviewed = ProviderDocument::query()->whereBelongsTo($provider, 'user')->whereNull('superseded_at')
                        ->where('review_status', 'Approved')->whereIn('type', ProviderProfile::REQUIRED_DOCUMENTS)
                        ->where(fn (Builder $query) => $query->whereNull('expires_on')->orWhereDate('expires_on', '>=', CarbonImmutable::today('Africa/Nairobi')))
                        ->distinct()->pluck('type')->all();
                    if (array_diff(ProviderProfile::REQUIRED_DOCUMENTS, $reviewed)) {
                        throw ValidationException::withMessages(['step' => 'Review and approve the current identity and qualification documents first.']);
                    }
                }
                $steps[$step] = now()->toIso8601String();
                $profile->update([
                    'verification_steps' => $steps, 'verification_feedback' => $data['feedback'] ?? null,
                    'status' => $step === 'approved' ? 'Approved' : 'Pending',
                    'verification' => $step === 'approved' ? 'Verified' : 'Under Review',
                ]);
            }
            $provider->notify(new ProviderActivity('compliance', 'Verification status updated', route('account.provider.section', 'verification')));
        });

        return back()->with('status', 'Review saved.');
    }

    public function document(Request $request, User $provider, int $document): RedirectResponse
    {
        $data = $request->validate([
            'review_status' => ['required', Rule::in(['Approved', 'Rejected'])],
            'review_feedback' => ['nullable', 'required_if:review_status,Rejected', 'string', 'max:2000'],
        ]);
        DB::transaction(function () use ($provider, $document, $data): void {
            $this->profile($provider, lock: true);
            $file = ProviderDocument::query()->whereBelongsTo($provider, 'user')->whereNull('superseded_at')->lockForUpdate()->findOrFail($document);
            $file->update($data + ['reviewed_at' => now()]);
            $provider->notify(new ProviderActivity('compliance', 'Document review updated', route('account.provider.section', 'documents')));
        });

        return back()->with('status', 'Document review saved.');
    }

    public function downloadDocument(User $provider, int $document): StreamedResponse
    {
        $this->profile($provider);
        $file = ProviderDocument::query()->whereBelongsTo($provider, 'user')->findOrFail($document);
        abort_unless(Storage::disk('local')->exists($file->path), 404);

        return Storage::disk('local')->download($file->path, $file->name, [
            'Content-Type' => 'application/octet-stream', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store',
        ]);
    }

    public function certificate(Request $request, User $provider): RedirectResponse
    {
        $data = $request->validate(['certificate' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120']]);
        $path = null;
        try {
            DB::transaction(function () use ($provider, $data, &$path): void {
                abort_unless($this->profile($provider, lock: true)->isVerified(), 409);
                $file = $data['certificate'];
                $path = $file->store('provider-documents/'.$provider->id, 'local');
                if (! $path) {
                    throw ValidationException::withMessages(['certificate' => 'The certificate could not be saved.']);
                }
                $previous = ProviderDocument::query()->whereBelongsTo($provider, 'user')->where('type', 'certificate')->whereNull('superseded_at')->first();
                $previous?->update(['superseded_at' => now()]);
                ProviderDocument::query()->create([
                    'user_id' => $provider->id, 'name' => 'VALYNK certificate.pdf', 'type' => 'certificate', 'path' => $path,
                    'review_status' => 'Approved', 'reviewed_at' => now(), 'supersedes_id' => $previous?->id,
                ]);
                $provider->notify(new ProviderActivity('compliance', 'Your VALYNK certificate is available', route('account.provider.section', 'verification')));
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return back()->with('status', 'Certificate issued.');
    }

    public function opportunity(Request $request, User $provider): RedirectResponse
    {
        abort_unless($provider->can('manage-provider'), 404);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'], 'organisation' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'], 'location' => ['nullable', 'required_unless:delivery_mode,Online', 'string', 'max:100'],
            'delivery_mode' => ['required', Rule::in(ProviderOpportunity::MODES)], 'age_group' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:3000'], 'requirements' => ['required', 'string', 'max:3000'],
            'deadline_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ]);
        $deadline = isset($data['deadline_at']) ? CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['deadline_at'], 'Africa/Nairobi')->utc() : null;
        if ($deadline && $deadline->lte(now())) {
            throw ValidationException::withMessages(['deadline_at' => 'Choose a deadline in the future.']);
        }
        $opportunity = ProviderOpportunity::query()->create(array_replace($data, ['published_at' => now(), 'deadline_at' => $deadline]));
        ProviderProfile::query()->matchable()->where('category', $opportunity->category)->with('user')
            ->when($opportunity->delivery_mode !== 'Online', fn (Builder $query) => $query->whereHas('user',
                fn (Builder $users) => $users->whereRaw('LOWER(location) = ?', [mb_strtolower($opportunity->location)])))
            ->chunkById(100, function ($profiles) use ($opportunity): void {
                foreach ($profiles as $profile) {
                    $profile->user->notify(new ProviderActivity('opportunity', 'New opportunity: '.$opportunity->title, route('account.provider.opportunities.show', $opportunity)));
                }
            });

        return back()->with('status', 'Opportunity published.');
    }

    public function application(Request $request, User $provider, int $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['In Review', 'Shortlisted', 'Accepted', 'Declined'])],
            'development_connection_id' => ['nullable', 'integer', 'prohibited_unless:status,Accepted'],
        ]);
        DB::transaction(function () use ($provider, $application, $data): void {
            $profile = $this->profile($provider, lock: true);
            $record = ProviderApplication::query()->where('provider_profile_id', $profile->id)->lockForUpdate()->findOrFail($application);
            $changed = $record->status !== $data['status'];
            abort_if($changed && ! in_array($data['status'], ProviderApplication::TRANSITIONS[$record->status] ?? [], true), 409);
            if (isset($data['development_connection_id'])) {
                DevelopmentConnection::query()->where('provider_profile_id', $profile->id)
                    ->whereIn('status', DevelopmentConnection::ENGAGEMENT_STATES)->findOrFail($data['development_connection_id']);
            }
            $record->update($data);
            if ($changed) {
                $provider->notify(new ProviderActivity('opportunity', 'Application '.$data['status'], route('account.provider.opportunities.show', $record->provider_opportunity_id)));
            }
        });

        return back()->with('status', 'Application updated.');
    }

    public function invoice(Request $request, User $provider): RedirectResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9-]+$/D'],
            'client' => ['required', 'string', 'max:160'], 'description' => ['required', 'string', 'max:2000'],
            'amount' => ['required', 'decimal:0,2', 'min:0.01', 'max:10000000'],
            'issued_on' => ['required', 'date_format:Y-m-d'], 'due_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:issued_on'],
            'development_connection_id' => ['nullable', 'integer'],
        ]);
        DB::transaction(function () use ($data, $provider): void {
            $profile = $this->profile($provider, lock: true);
            if (isset($data['development_connection_id'])) {
                DevelopmentConnection::query()->where('provider_profile_id', $profile->id)->findOrFail($data['development_connection_id']);
            }
            $invoice = ProviderInvoice::query()->firstOrCreate(
                ['provider_profile_id' => $profile->id, 'reference' => $data['reference']],
                collect($data)->except('amount')->all() + ['amount_cents' => (int) round((float) $data['amount'] * 100)],
            );
            if ($invoice->wasRecentlyCreated) {
                $provider->notify(new ProviderActivity('payment', 'Invoice '.$invoice->reference.' is available', route('account.provider.invoices.show', $invoice)));
            }
        });

        return back()->with('status', 'Invoice recorded.');
    }

    public function payment(Request $request, User $provider, int $invoice): RedirectResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9-]+$/D'],
            'amount' => ['required', 'decimal:0,2', 'min:0.01', 'max:10000000'],
            'method' => ['required', Rule::in(['Bank transfer', 'M-Pesa', 'Card', 'Cash'])],
            'received_at' => ['required', 'date_format:Y-m-d\TH:i'],
        ]);
        $received = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['received_at'], 'Africa/Nairobi')->utc();
        if ($received->isFuture()) {
            throw ValidationException::withMessages(['received_at' => 'Enter the time the payment was received.']);
        }
        DB::transaction(function () use ($provider, $invoice, $data, $received): void {
            $profile = $this->profile($provider, lock: true);
            $record = ProviderInvoice::query()->where('provider_profile_id', $profile->id)->lockForUpdate()->findOrFail($invoice);
            $cents = (int) round((float) $data['amount'] * 100);
            $existing = ProviderPayment::query()->where('reference', $data['reference'])->first();
            if ($existing && $existing->provider_invoice_id === $record->id && $existing->amount_cents === $cents && $existing->method === $data['method']) {
                return;
            }
            if ($existing || $cents > $record->balanceCents()) {
                throw ValidationException::withMessages(['amount' => 'Use a unique reference and an amount within the invoice balance.']);
            }
            $payment = ProviderPayment::query()->firstOrCreate(
                ['reference' => $data['reference']],
                ['provider_invoice_id' => $record->id, 'method' => $data['method'], 'amount_cents' => $cents, 'received_at' => $received],
            );
            if (! $payment->wasRecentlyCreated) {
                throw ValidationException::withMessages(['reference' => 'That payment reference is already on file.']);
            }
            $provider->notify(new ProviderActivity('payment', 'Payment recorded for '.$record->reference, route('account.provider.invoices.show', $record)));
        }, attempts: 3);

        return back()->with('status', 'Payment recorded.');
    }

    public function feedback(Request $request, User $provider, int $connection): RedirectResponse
    {
        $rating = $request->validate(['client_rating' => ['required', 'integer', 'between:1,5']])['client_rating'];
        $profile = $this->profile($provider);
        DevelopmentConnection::query()->where('provider_profile_id', $profile->id)->where('status', 'Completed')->findOrFail($connection)
            ->update(['client_rating' => $rating]);

        return back()->with('status', 'Client feedback recorded.');
    }

    private function profile(User $provider, bool $lock = false): ProviderProfile
    {
        abort_unless($provider->account_type === 'Provider' && ! $provider->is_admin, 404);

        return $provider->providerProfile()->when($lock, fn (Builder $query) => $query->lockForUpdate())->firstOrFail();
    }
}
