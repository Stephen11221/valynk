@php
    $colors = ['#5217de', '#ff9c20', '#3e87eb', '#15965c', '#d64c91', '#655797'];
    $byteTotal = (int) $totals->bytes;
    $segments = [];
    $position = 0;
    foreach ($typeSizes->values() as $index => $bytes) {
        if ($byteTotal && $bytes) {
            $end = $position + 100 * $bytes / $byteTotal;
            $segments[] = $colors[$index % count($colors)].' '.number_format($position, 4, '.', '').'% '.number_format($end, 4, '.', '').'%';
            $position = $end;
        }
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eef0f7';
@endphp
<aside class="institution-referral-insights institution-program-insights institution-doc-insights" aria-label="Document insights">
    <section class="institution-panel">
        <h2>Storage Overview</h2>
        <div class="institution-status-breakdown">
            <div class="institution-status-ring" style="background: {{ $ring }}" aria-hidden="true"><span><strong>{{ $size($byteTotal) }}</strong><small>Used</small></span></div>
            <ul>
                @forelse ($typeSizes as $extension => $bytes)
                    <li><span class="institution-status-dot" style="background: {{ $colors[$loop->index % count($colors)] }}"></span><span>{{ strtoupper($extension) }}</span><strong>{{ $size($bytes) }}</strong></li>
                @empty
                    <li class="institution-doc-empty">Your library is empty.</li>
                @endforelse
            </ul>
        </div>
        <a class="institution-outline-button institution-view-referrals" href="{{ route($indexRoute, ['sort' => 'size']) }}">Manage Storage <i class="fa-regular fa-folder" aria-hidden="true"></i></a>
    </section>
    <section class="institution-panel">
        <div class="institution-panel-heading"><h2>Recent Documents</h2><a href="{{ route($indexRoute, ['sort' => 'recent']) }}">View All</a></div>
        <ul class="institution-document-recent">
            @forelse ($recent as $document)
                <li>@include('account.partials.institution-document-icon')<div><strong>{{ $document->name }}</strong><small>{{ \App\Models\InstitutionDocument::CATEGORIES[$document->category] }} · {{ $document->created_at->timezone('Africa/Nairobi')->format('j M Y') }}</small></div>
                    <a href="{{ route('account.institution.documents.download', $document) }}" aria-label="Download {{ $document->name }}"><i class="fa-solid fa-download" aria-hidden="true"></i></a></li>
            @empty
                <li>No documents uploaded yet.</li>
            @endforelse
        </ul>
    </section>
    <section class="institution-panel">
        <div class="institution-panel-heading"><h2>Document Categories</h2><a href="{{ $indexUrl }}">View All</a></div>
        <ul class="institution-document-categories">
            @foreach (\App\Models\InstitutionDocument::CATEGORIES as $category => $label)
                <li><a href="{{ route($indexRoute, ['category' => $category]) }}"><i class="fa-regular fa-folder" aria-hidden="true"></i><span>{{ $label }}</span><strong>{{ number_format($categoryCounts->get($category, 0)) }}</strong></a></li>
            @endforeach
        </ul>
    </section>
</aside>
