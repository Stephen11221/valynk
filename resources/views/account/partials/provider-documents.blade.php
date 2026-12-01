<div class="provider-content-grid">
    <section class="provider-panel">
        <h2>Documents and review history</h2>
        @forelse ($documents as $document)
            @php($expired = $document->expires_on?->toDateString() < now('Africa/Nairobi')->toDateString() && $document->expires_on !== null)
            <article class="provider-document">
                <div class="provider-record">
                    <div><h3>{{ $documentTypes[$document->type] ?? 'Other' }}</h3><p>{{ $document->name }}</p>
                        <small>Uploaded {{ $document->created_at->timezone('Africa/Nairobi')->format('j M Y') }}@if ($document->expires_on) · {{ $expired ? 'Expired' : 'Expires' }} {{ $document->expires_on->format('j M Y') }}@endif</small>
                    </div>
                    <span class="provider-status-pill {{ str($document->review_status)->slug() }}">{{ $document->review_status }}{{ $document->superseded_at ? ' · Replaced' : '' }}</span>
                    <a class="provider-action secondary" href="{{ route('account.provider.documents.download', $document) }}">Download</a>
                </div>
                @if ($document->review_feedback)<p class="provider-copy-block">{{ $document->review_feedback }}</p>@endif
                @if (!$document->superseded_at && $document->type !== 'certificate')
                    <details><summary>Replace document</summary>
                        <form class="provider-form provider-section-gap" action="{{ route('account.provider.documents.replace', $document) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label>File<input name="document" type="file" accept=".pdf,.jpg,.jpeg,.png" required></label>
                            <label>New expiry date, if applicable<input name="expires_on" type="date"></label>
                            <button class="provider-action" type="submit">Upload replacement</button>
                        </form>
                    </details>
                @endif
            </article>
        @empty
            <p class="provider-empty-inline">No files have been uploaded.</p>
        @endforelse
        {{ $documents->links() }}
    </section>
    <section class="provider-panel provider-upload">
        <h2>Upload document</h2>
        <p>PDF, JPG or PNG up to {{ round($uploadLimitKb / 1024, 1) }} MB.</p>
        <form class="provider-form" action="{{ route('account.provider.documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label>Document type<select name="type" required><option value="">Choose type</option>
                @foreach (Arr::except($documentTypes, 'certificate') as $key => $label)<option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>@endforeach
            </select></label>
            <label>File<input name="document" type="file" accept=".pdf,.jpg,.jpeg,.png" required></label>
            <label>Expiry date, if applicable<input type="date" name="expires_on"></label>
            <button class="provider-action" type="submit">Upload document</button>
        </form>
    </section>
</div>
