@extends('layouts.institution')

@section('title', 'Referrals & Matches')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use App\Models\InstitutionReferral;

    $title = 'Referrals & Matches';
    $indexUrl = route('account.institution.referrals.index');
    $total = (int) $statusCounts->sum();
    $matched = (int) $statusCounts->get('Matched', 0);
    $matchRate = $total ? round(100 * $matched / $total).'%' : '—';
    $metrics = [
        ['All Referrals', number_format($total), 'user-plus', 'purple', null],
        ['Pending', number_format((int) $statusCounts->get('Pending', 0)), 'clock', 'orange', null],
        ['Matched', number_format($matched), 'circle-check', 'blue', null],
        ['Declined', number_format((int) $statusCounts->get('Declined', 0)), 'circle-xmark', 'pink', null],
        ['Match Rate', $matchRate, 'clipboard-check', 'green', null],
    ];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'Track referrals you’ve made and match outcomes.', 'searchLabel' => 'Search referrals'])
        @include('account.partials.status')
        @include('account.partials.institution-record-metrics')

        <div class="institution-panel institution-record-panel">
            @include('account.partials.institution-record-filters', [
                'searchPlaceholder' => 'Search by student, program or provider…',
                'createUrl' => route('account.institution.referrals.create'),
                'createLabel' => 'New Referral',
                'filterOptions' => [
                    'status' => ['All Statuses', InstitutionReferral::STATUSES],
                    'program' => ['All Programs', $programs],
                    'stage' => ['All Stages', InstitutionReferral::STAGES],
                ],
            ])
            <div class="institution-referral-grid">
                <section class="institution-referral-list" aria-label="Referral records">
                    <div class="institution-table-scroll" role="region" aria-label="Referral table" tabindex="0">
                        <table class="institution-record-table institution-referral-table">
                            <thead><tr>
                                <th scope="col">Student</th><th scope="col">Program Interest</th><th scope="col">Referred On</th><th scope="col">Status</th><th scope="col">Stage</th><th scope="col">Matched With</th><th scope="col">Match Date</th><th scope="col">Score</th><th scope="col">Actions</th>
                            </tr></thead>
                            <tbody>
                                @forelse ($referrals as $referral)
                                    <tr>
                                        <th scope="row">@include('account.partials.institution-record-person', ['person' => $referral->student, 'detail' => 'Grade '.$referral->student->grade])</th>
                                        <td><strong>{{ $referral->program }}</strong></td>
                                        <td>{{ $referral->referred_on->format('d M Y') }}</td>
                                        <td><span class="institution-record-badge" data-value="{{ str($referral->status)->slug() }}">{{ $referral->status }}</span></td>
                                        <td><span class="institution-record-badge" data-value="{{ str($referral->stage)->slug() }}">{{ $referral->stage }}</span></td>
                                        <td>{{ $referral->matched_with ?? '—' }}</td>
                                        <td>{{ $referral->matched_on?->format('d M Y') ?? '—' }}</td>
                                        <td class="institution-match-score">{{ $referral->score !== null ? $referral->score.'%' : '—' }}</td>
                                        <td><a class="institution-row-action" href="{{ route('account.institution.referrals.edit', $referral) }}" aria-label="View or edit referral for {{ $referral->student->name }}"><i class="fa-regular fa-eye" aria-hidden="true"></i></a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="institution-table-empty"><i class="fa-solid fa-link" aria-hidden="true"></i><strong>No referrals to display</strong><span>Create a referral or adjust the current filters.</span></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @include('account.partials.institution-record-pagination', ['records' => $referrals, 'recordLabel' => 'referrals'])
                </section>
                @include('account.partials.institution-referral-insights')
            </div>
        </div>
    </div>
@endsection
