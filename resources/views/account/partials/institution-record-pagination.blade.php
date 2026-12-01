<div class="institution-record-pagination">
    <p>Showing {{ $records->firstItem() ?? 0 }} to {{ $records->lastItem() ?? 0 }} of {{ number_format($records->total()) }} {{ $recordLabel }}</p>
    @if ($records->hasPages())
        <nav class="institution-pagination-pages" aria-label="{{ ucfirst($recordLabel) }} pages">
            @if ($records->previousPageUrl())<a href="{{ $records->previousPageUrl() }}" aria-label="Previous page"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>@endif
            @php($nearPage = min($records->currentPage(), $records->lastPage()))
        @php($visiblePages = array_unique([1, ...range(max(1, $nearPage - 1), min($records->lastPage(), $nearPage + 1)), $records->lastPage()]))
            @php($previousPage = 0)
            @foreach ($visiblePages as $page)
                @if ($page - $previousPage > 1)<span>…</span>@endif
                <a href="{{ $records->url($page) }}" @if($records->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
                @php($previousPage = $page)
            @endforeach
            @if ($records->nextPageUrl())<a href="{{ $records->nextPageUrl() }}" aria-label="Next page"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>@endif
        </nav>
    @endif
    <form action="{{ $indexUrl }}" method="GET" aria-label="Page size">
        @foreach (\Illuminate\Support\Arr::except($filters, 'per_page') as $field => $value)
            @if(filled($value))<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endif
        @endforeach
        <label>
            <span class="sr-only">Records per page</span>
            <select name="per_page" onchange="this.form.requestSubmit()">
                @foreach ([10, 25, 50] as $size)
                    <option value="{{ $size }}" @selected($records->perPage() === $size)>{{ $size }} per page</option>
                @endforeach
            </select>
        </label>
    </form>
</div>
