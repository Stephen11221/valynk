<div class="school-list">
    @forelse ($records as $item)
        <article class="school-panel school-list-item">
            <div>
                <h3><a href="{{ route('organisations.requests.show', $item) }}">{{ $item->title }}</a></h3>
                <p>{{ config('organisations.modules.'.$item->module.'.label') }} · {{ $item->created_at->timezone('Africa/Nairobi')->format('j M Y') }}</p>
            </div>
            <span class="school-badge">{{ \App\Models\OrganisationRequest::STATUSES[$item->status] }}</span>
        </article>
    @empty
        <p class="school-panel">There are no requests to show.</p>
    @endforelse
</div>
