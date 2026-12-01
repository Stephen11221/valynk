@extends('layouts.admin')
@section('title', 'Provider workflows')
@section('header_title', $provider->name)
@section('header_subtitle', 'Review provider onboarding, opportunity applications and recorded payments.')

@section('content')
    @if (session('status'))<p role="status" class="rounded-lg bg-emerald-50 p-3 text-emerald-900">{{ session('status') }}</p>@endif
    @if ($errors->any())<div class="rounded-lg bg-rose-50 p-3 text-rose-900" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @php
        $sectionClass = 'grid gap-4 rounded-xl border border-slate-200 bg-white p-5';
        $formClass = 'grid gap-3 rounded-lg border border-slate-200 p-4';
        $inputClass = 'block w-full rounded-lg border border-slate-300 p-2';
        $buttonClass = 'w-fit rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white';
        $steps = $profile?->verification_steps ?? [];
        $nextStep = collect(\App\Models\ProviderProfile::VERIFICATION_STEPS)->except('submitted')->keys()->first(fn ($step) => !isset($steps[$step]));
    @endphp

    <a class="font-semibold text-indigo-700" href="{{ route('admin.providers.edit', $provider) }}">← Provider account</a>
    <div class="grid gap-4 xl:grid-cols-2">
        <section class="{{ $sectionClass }}">
            <h2 class="text-lg font-bold">Application &amp; verification</h2>
            <p>{{ $profile?->status ?? 'Pending' }} · {{ $profile?->verification ?? 'Not Verified' }}</p>
            @if ($profile?->verification_feedback)<p>{{ $profile->verification_feedback }}</p>@endif
            @if (isset($steps['submitted']) && !$profile->isVerified())
                <form class="{{ $formClass }}" method="POST" action="{{ route('admin.providers.workflows.review', $provider) }}">
                    @csrf
                    <label>Next decision<select name="step" class="{{ $inputClass }}">
                        @if ($nextStep && $profile->verification === 'Under Review')
                            <option value="{{ $nextStep }}">Complete {{ \App\Models\ProviderProfile::VERIFICATION_STEPS[$nextStep] }}</option>
                        @endif
                        <option value="needs-information">Request missing information</option>
                    </select></label>
                    <label>Provider-visible feedback<textarea name="feedback" class="{{ $inputClass }}" maxlength="2000"></textarea></label>
                    <button class="{{ $buttonClass }}">Save review</button>
                </form>
            @elseif ($profile?->isVerified())
                <form class="{{ $formClass }}" method="POST" enctype="multipart/form-data" action="{{ route('admin.providers.workflows.certificate', $provider) }}">
                    @csrf
                    <label>Issue certificate (PDF)<input class="{{ $inputClass }}" type="file" name="certificate" accept=".pdf" required></label>
                    <button class="{{ $buttonClass }}">Issue certificate</button>
                </form>
            @else
                <p>The provider has not submitted an application.</p>
            @endif
        </section>
        <section class="{{ $sectionClass }}">
            <h2 class="text-lg font-bold">Private documents</h2>
            @forelse ($documents as $document)
                <details class="{{ $formClass }}">
                    <summary class="cursor-pointer font-semibold">{{ \App\Models\ProviderDocument::TYPES[$document->type] ?? 'Other' }} · {{ $document->review_status }}{{ $document->superseded_at ? ' · Replaced' : '' }}</summary>
                    @if ($profile)<a class="text-indigo-700 underline" href="{{ route('admin.providers.workflows.documents.download', [$provider, $document]) }}">{{ $document->name }}</a>@endif
                    @if ($document->review_feedback)<p>{{ $document->review_feedback }}</p>@endif
                    @if ($profile && !$document->superseded_at && $document->type !== 'certificate')
                        <form class="grid gap-2" method="POST" action="{{ route('admin.providers.workflows.documents.review', [$provider, $document]) }}">
                            @csrf
                            <label>Review status<select name="review_status" class="{{ $inputClass }}"><option>Approved</option><option>Rejected</option></select></label>
                            <label>Provider-visible feedback<textarea name="review_feedback" class="{{ $inputClass }}" maxlength="2000"></textarea></label>
                            <button class="{{ $buttonClass }}">Save document review</button>
                        </form>
                    @endif
                </details>
            @empty
                <p>No documents on file.</p>
            @endforelse
            {{ $documents->links() }}
        </section>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <section class="{{ $sectionClass }}">
            <h2 class="text-lg font-bold">Publish an opportunity</h2>
            <form class="{{ $formClass }}" method="POST" action="{{ route('admin.providers.workflows.opportunities.store', $provider) }}">
                @csrf
                <label>Title<input class="{{ $inputClass }}" name="title" maxlength="150" required></label>
                <label>Organisation<input class="{{ $inputClass }}" name="organisation" maxlength="150" required></label>
                <label>Provider category<input class="{{ $inputClass }}" name="category" maxlength="100" value="{{ $profile?->category }}" required></label>
                <label>Location<input class="{{ $inputClass }}" name="location" maxlength="100" value="{{ $provider->location }}"></label>
                <label>Delivery mode<select class="{{ $inputClass }}" name="delivery_mode">@foreach (\App\Models\ProviderOpportunity::MODES as $mode)<option>{{ $mode }}</option>@endforeach</select></label>
                <label>Age group<input class="{{ $inputClass }}" name="age_group" maxlength="100"></label>
                <label>Description<textarea class="{{ $inputClass }}" name="description" maxlength="3000" required></textarea></label>
                <label>Requirements<textarea class="{{ $inputClass }}" name="requirements" maxlength="3000" required></textarea></label>
                <label>Deadline (EAT)<input class="{{ $inputClass }}" type="datetime-local" name="deadline_at"></label>
                <button class="{{ $buttonClass }}">Publish opportunity</button>
            </form>
            <h3 class="font-bold">Recently published</h3>
            @forelse ($opportunities as $opportunity)
                <p>{{ $opportunity->title }} · {{ $opportunity->category }} · {{ $opportunity->isOpen() ? 'Open' : 'Closed' }}</p>
            @empty
                <p>No published opportunities yet.</p>
            @endforelse
        </section>
        <section class="{{ $sectionClass }}">
            <h2 class="text-lg font-bold">Opportunity applications</h2>
            @forelse ($applications as $application)
                <article class="{{ $formClass }}">
                    <h3 class="font-semibold">{{ $application->opportunity->title }} · {{ $application->status }}</h3>
                    <p class="whitespace-pre-line">{{ $application->statement }}</p>
                    @if (isset(\App\Models\ProviderApplication::TRANSITIONS[$application->status]))
                        <form class="grid gap-2" method="POST" action="{{ route('admin.providers.workflows.applications.update', [$provider, $application]) }}">
                            @csrf @method('PATCH')
                            <label>Status<select name="status" class="{{ $inputClass }}">
                                @foreach (\App\Models\ProviderApplication::TRANSITIONS[$application->status] as $status)<option>{{ $status }}</option>@endforeach
                            </select></label>
                            <button class="{{ $buttonClass }}">Update application</button>
                        </form>
                    @elseif ($application->status === 'Accepted')
                        <form class="grid gap-2" method="POST" action="{{ route('admin.providers.workflows.applications.update', [$provider, $application]) }}">
                            @csrf @method('PATCH') <input type="hidden" name="status" value="Accepted">
                            <label>Linked engagement<select name="development_connection_id" class="{{ $inputClass }}">
                                <option value="">No engagement linked</option>
                                @foreach ($engagements as $engagement)<option value="{{ $engagement->id }}" @selected($application->development_connection_id === $engagement->id)>#{{ $engagement->id }} · {{ $engagement->status }}</option>@endforeach
                            </select></label>
                            <button class="{{ $buttonClass }}">Save engagement link</button>
                        </form>
                    @endif
                </article>
            @empty
                <p>No applications from this provider.</p>
            @endforelse
            {{ $applications->links() }}
        </section>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <section class="{{ $sectionClass }}">
            <h2 class="text-lg font-bold">Provider invoices</h2>
            @if ($profile)
                <form class="{{ $formClass }}" method="POST" action="{{ route('admin.providers.workflows.invoices.store', $provider) }}">
                    @csrf
                    <label>Invoice reference<input class="{{ $inputClass }}" name="reference" maxlength="80" required></label>
                    <label>Client<input class="{{ $inputClass }}" name="client" maxlength="160" required></label>
                    <label>Description<textarea class="{{ $inputClass }}" name="description" maxlength="2000" required></textarea></label>
                    <label>Amount (KSh)<input class="{{ $inputClass }}" name="amount" type="number" min=".01" step=".01" required></label>
                    <label>Date issued<input class="{{ $inputClass }}" name="issued_on" type="date" required></label>
                    <label>Due date<input class="{{ $inputClass }}" name="due_on" type="date" required></label>
                    <label>Engagement<select class="{{ $inputClass }}" name="development_connection_id">
                        <option value="">No linked engagement</option>
                        @foreach ($engagements as $engagement)<option value="{{ $engagement->id }}">#{{ $engagement->id }} · {{ $engagement->status }}</option>@endforeach
                    </select></label>
                    <button class="{{ $buttonClass }}">Record invoice</button>
                </form>
            @endif
            @forelse ($invoices as $invoice)
                <details class="{{ $formClass }}">
                    <summary class="cursor-pointer font-semibold">{{ $invoice->reference }} · {{ $invoice->paymentStatus() }} · {{ \App\Services\ProviderPortalMetrics::money($invoice->balanceCents()) }} remaining</summary>
                    @if ($invoice->balanceCents() > 0)
                        <form class="grid gap-2" method="POST" action="{{ route('admin.providers.workflows.payments.store', [$provider, $invoice]) }}">
                            @csrf
                            <label>Payment reference<input class="{{ $inputClass }}" name="reference" maxlength="120" required></label>
                            <label>Amount (KSh)<input class="{{ $inputClass }}" name="amount" type="number" min=".01" step=".01" required></label>
                            <label>Method<select class="{{ $inputClass }}" name="method"><option>Bank transfer</option><option>M-Pesa</option><option>Card</option><option>Cash</option></select></label>
                            <label>Received (EAT)<input class="{{ $inputClass }}" name="received_at" type="datetime-local" required></label>
                            <button class="{{ $buttonClass }}">Record received payment</button>
                        </form>
                    @else
                        <p>This invoice is fully paid.</p>
                    @endif
                </details>
            @empty
                <p>No invoices on file.</p>
            @endforelse
            {{ $invoices->links() }}
        </section>
        <section class="{{ $sectionClass }}">
            <h2 class="text-lg font-bold">Recorded client feedback</h2>
            @forelse ($engagements->where('status', 'Completed') as $engagement)
                <form class="{{ $formClass }}" method="POST" action="{{ route('admin.providers.workflows.engagements.feedback', [$provider, $engagement]) }}">
                    @csrf
                    <label>Client rating for engagement #{{ $engagement->id }}<input class="{{ $inputClass }}" name="client_rating" type="number" min="1" max="5" value="{{ $engagement->client_rating }}" required></label>
                    <button class="{{ $buttonClass }}">Record rating</button>
                </form>
            @empty
                <p>Client feedback can be recorded after an engagement is completed.</p>
            @endforelse
        </section>
    </div>
@endsection
