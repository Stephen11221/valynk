@extends(auth()->user()?->can('use-family-workspace') ? 'development.workspace.flow' : 'layouts.account')
@section('title', $section === 4 ? 'Assessment Review' : 'Child Development Assessment')
@section('body-class', 'development-flow')
@push('styles')
    @include('development.partials.flow-styles')
@endpush
@section('content')
@php
    $sections = config('development.assessment_sections');
    $ratings = config('development.assessment_ratings');
    $answers = $assessment->answers['development_sections'];
    $completed = count($answers);
    $questionCount = array_sum(array_map(fn ($item) => count($item['questions']), $sections));
    $review = $section === 4;
    $previous = $section > 1 ? route('development.sections', [$child, $section - 1]) : (auth()->user()?->can('use-family-workspace') ? route('development.workspace', 'children') : route('development.home'));
@endphp
<div class="development-screen">
    <nav class="development-breadcrumb" aria-label="Breadcrumb"><a href="{{ (auth()->user()?->can('use-family-workspace') ? route('development.workspace', 'children') : route('development.home')) }}">My Children</a><span>{{ $child->name }}</span><span>{{ $review ? 'Review' : 'Assessment' }}</span></nav>
    <h1>{{ $review ? 'Assessment Review & Submission' : 'Mindset, Behaviour & Performance Assessment' }}</h1>
    <p>{{ $review ? 'Review your answers, choose your priorities and submit the assessment.' : 'Tell us what you observe about your child’s mindset, behaviour and learning habits.' }}</p>

    <div class="development-profile">
        <div>@include('development.partials.profile-summary', ['child' => $child])</div>
        <div><strong>{{ $completed }} of {{ $questionCount }} questions answered</strong><progress value="{{ $completed }}" max="{{ $questionCount }}" aria-label="Questions answered"></progress></div>
    </div>
    <ol class="development-stage-list" aria-label="Assessment sections">
        @foreach ($sections as $number => $item)
            <li @if($section === $number) aria-current="step" @endif>
                @if ($number <= $assessment->step)
                    <a href="{{ route('development.sections', [$child, $number]) }}"><b>{{ $number }}</b>{{ $item['title'] }}</a>
                @else
                    <span><b>{{ $number }}</b>{{ $item['title'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>

    <form class="development-card" method="POST" action="{{ route('development.sections.save', [$child, $section]) }}">
        @csrf
        @if (!$review && request('return_to_review') === '1' && $assessment->step >= 4)
            <input type="hidden" name="return_to_review" value="1">
        @endif
        @if ($errors->any())
            <div class="development-notice" role="alert"><strong>Check your responses.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @if ($review)
            <h2>Your Assessment Responses</h2>
            @foreach ($sections as $number => $item)
                <div class="development-review-row">
                    <details><summary>{{ $item['title'] }}</summary>
                        <dl class="development-details">@foreach ($item['questions'] as $key => $question)<div><dt>{{ $question }}</dt><dd>{{ $ratings[$answers[$key]] ?? 'Unanswered' }}</dd></div>@endforeach</dl>
                    </details>
                    <a href="{{ route('development.sections', [$child, $number, 'return_to_review' => 1]) }}">Edit<span class="sr-only"> section {{ $number }}</span></a>
                </div>
            @endforeach
            <div class="development-pair">
                <fieldset class="development-card development-tint">
                    <legend>Development priorities</legend>
                    <p>Select up to three areas to focus on.</p>
                    <input type="hidden" name="review_form" value="1">
                    @foreach (config('development.assessment_priorities') as $key => [$label])
                        <label class="development-check"><input type="checkbox" name="priorities[]" value="{{ $key }}" @checked(in_array($key, (array) old('priorities', old('review_form') ? [] : ($assessment->answers['development_priorities'] ?? [])), true))>{{ $label }}</label>
                    @endforeach
                </fieldset>
                <fieldset class="development-card development-tint">
                    <legend>Anything else we should know?</legend>
                    <label for="development-notes">Additional context <small>(optional)</small></label>
                    <textarea id="development-notes" name="notes" maxlength="500" rows="4">{{ old('notes', $assessment->answers['development_notes'] ?? '') }}</textarea>
                    <label for="development-accessibility">Learning or accessibility needs <small>(optional)</small></label>
                    <select id="development-accessibility" name="accessibility">
                        <option value="">Please select</option>
                        @foreach (['yes' => 'Yes', 'no' => 'No', 'prefer_not_to_say' => 'Prefer not to say'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('accessibility', $assessment->answers['development_accessibility'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div>
            <fieldset class="development-consent">
                <legend>Parental consent</legend>
                @foreach (['guardian' => 'I am the parent or legal guardian, or an adult completing my own profile.', 'consent' => 'I consent to VALYNK storing these answers and creating a development summary.', 'sharing' => 'I understand that sharing with a provider requires a separate connection request.'] as $key => $label)
                    <label class="development-check"><input type="checkbox" name="{{ $key }}" value="1" required @checked(old($key, old('review_form') ? false : (bool) $assessment->consented_at))>{{ $label }}</label>
                @endforeach
            </fieldset>
        @else
            <h2>{{ $sections[$section]['title'] }}</h2>
            <p>Choose the response that best reflects what you’ve observed.</p>
            @foreach ($sections[$section]['questions'] as $key => $question)
                <fieldset class="development-question">
                    <legend>{{ $question }}</legend>
                    <div class="development-rating-options">
                        @foreach ($ratings as $value => $label)
                            <label><input type="radio" name="responses[{{ $key }}]" value="{{ $value }}" required @checked(old('responses.'.$key, $answers[$key] ?? null) === $value)>{{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        @endif
        <div class="development-actions">
            <a class="development-action secondary" href="{{ $previous }}">Back</a>
            <button class="development-action secondary" type="submit" name="action" value="save" formnovalidate>Save &amp; Resume Later</button>
            <button class="development-action" type="submit" name="action" value="continue">{{ $review ? 'Submit & View Results' : (($section === 3 || (request('return_to_review') === '1' && $assessment->step >= 4)) ? 'Review My Responses' : 'Continue to Section '.($section + 1)) }} <span aria-hidden="true">→</span></button>
        </div>
    </form>
</div>
@endsection
