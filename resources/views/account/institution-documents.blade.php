@extends('layouts.institution')

@section('title', 'Documents')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@php
    use App\Models\InstitutionDocument;
    use Illuminate\Support\Arr;
    use Illuminate\Support\Number;

    $title = 'Documents';
    $indexRoute = 'account.institution.documents.index';
    $indexUrl = route($indexRoute);
    $size = fn ($bytes) => Number::fileSize((int) $bytes, precision: 1);
    $metrics = [
        ['Total Documents', number_format($totals->files), 'file-lines', 'purple', null],
        ['Folders', number_format($folders->count()), 'folder-open', 'green', null],
        ['Total Downloads', number_format($totals->downloads), 'download', 'orange', null],
        ['Shared Documents', number_format($totals->shared), 'eye', 'blue', null],
        ['Storage Used', $size($totals->bytes), 'server', 'purple', null],
    ];
    $formFilters = [
        'category' => ['All Categories', InstitutionDocument::CATEGORIES],
        'type' => ['All Types', array_combine(array_diff(InstitutionDocument::EXTENSIONS, ['jpeg']), array_map('strtoupper', array_diff(InstitutionDocument::EXTENSIONS, ['jpeg'])))],
        'program' => ['All Programs', $programs],
    ];
@endphp

@section('content')
    <div class="institution-workspace">
        @include('account.partials.institution-records-heading', ['description' => 'Store, organize, and manage your institution’s files.', 'searchLabel' => 'Search documents'])
        @include('account.partials.status')
        @if ($errors->any())<p role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">{{ $errors->first() }}</p>@endif
        <div class="institution-program-summary">
            @include('account.partials.institution-record-metrics')
            <a class="institution-primary-button" href="{{ route('account.institution.documents.create', Arr::only($filters, ['folder'])) }}"><i class="fa-solid fa-upload" aria-hidden="true"></i> Upload Document</a>
        </div>

        <div class="institution-program-grid">
            <section class="institution-panel institution-record-panel institution-document-list" aria-label="Document library">
                <header class="institution-document-folders">
                    <div class="institution-panel-heading"><h2>Folders</h2><a href="{{ route('account.institution.documents.folders') }}">View All Folders <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                    <div class="institution-folder-tray">
                        @foreach ($folders->take(5) as $folder)
                            <a href="{{ route($indexRoute, ['folder' => $folder->id] + $filters) }}" @if ((int) ($filters['folder'] ?? 0) === $folder->id) aria-current="true" @endif>
                                <span class="institution-document-icon" data-file="folder"><i class="fa-regular fa-folder" aria-hidden="true"></i></span>
                                <span><strong>{{ $folder->name }}</strong><small>{{ number_format($folder->documents_count) }} {{ Str::plural('file', $folder->documents_count) }}</small></span>
                            </a>
                        @endforeach
                        @if ($folders->isEmpty())
                            <a href="{{ route('account.institution.documents.folders') }}"><span class="institution-document-icon" data-file="folder"><i class="fa-solid fa-folder-plus" aria-hidden="true"></i></span><strong>Create a Folder</strong></a>
                        @endif
                    </div>
                </header>
                <form class="institution-record-filters" method="GET" action="{{ $indexUrl }}" aria-label="Document filters">
                    @foreach (Arr::only($filters, ['month', 'folder', 'per_page']) as $field => $value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
                    <label class="institution-record-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="sr-only">Search documents</span><input name="q" type="search" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Search documents…"></label>
                    @foreach ($formFilters as $filter => [$label, $options])
                        <label><span class="sr-only">{{ $label }}</span><select name="{{ $filter }}">
                            <option value="">{{ $label }}</option>
                            @foreach ($options as $key => $option)<option value="{{ $key }}" @selected((string) ($filters[$filter] ?? '') === (string) $key)>{{ $option }}</option>@endforeach
                        </select></label>
                    @endforeach
                    <button type="submit" class="institution-outline-button"><i class="fa-solid fa-filter" aria-hidden="true"></i> Filters</button>
                    @if (collect($filters)->except(['sort', 'per_page'])->filter()->isNotEmpty())<a class="institution-clear-filters" href="{{ $indexUrl }}">Clear</a>@endif
                    <label class="institution-document-sort"><span class="sr-only">Sort documents</span><select name="sort" onchange="this.form.requestSubmit()">
                        @foreach (['recent' => 'Newest First', 'oldest' => 'Oldest First', 'name' => 'Name', 'size' => 'Largest First'] as $sort => $label)
                            <option value="{{ $sort }}" @selected(($filters['sort'] ?? 'recent') === $sort)>{{ $label }}</option>
                        @endforeach
                    </select></label>
                </form>
                @if (!empty($filters['folder']))
                    <p class="institution-document-scope">Folder {{ $folders->firstWhere('id', (int) $filters['folder'])?->name }}</p>
                @endif
                <div class="institution-table-scroll" role="region" aria-label="Documents table" tabindex="0">
                    <table class="institution-record-table institution-documents-table">
                        <thead><tr>@foreach (['Document Name', 'Category', 'Program', 'Uploaded By', 'Date Uploaded', 'Size', 'Actions'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
                        <tbody>
                            @forelse ($documents as $document)
                                <tr>
                                    <th scope="row"><span class="institution-record-person">@include('account.partials.institution-document-icon')<span><strong>{{ $document->name }}</strong>@if($document->folder)<small>{{ $document->folder->name }}</small>@endif</span></span></th>
                                    <td><span class="institution-record-badge" data-value="{{ $document->category }}">{{ InstitutionDocument::CATEGORIES[$document->category] }}</span></td>
                                    <td>{{ $document->program?->name ?? '—' }}</td>
                                    <td><span class="institution-program-provider"><span aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>{{ $user->name }}</span></td>
                                    <td>{{ $document->created_at->timezone('Africa/Nairobi')->format('d M Y') }}<small>{{ $document->created_at->timezone('Africa/Nairobi')->format('g:i A') }}</small></td>
                                    <td>{{ $size($document->size) }}</td>
                                    <td><div class="institution-document-actions"><a class="institution-row-action" href="{{ route('account.institution.documents.download', $document) }}" aria-label="Download {{ $document->name }}"><i class="fa-solid fa-download" aria-hidden="true"></i></a><a class="institution-row-action" href="{{ route('account.institution.documents.edit', $document) }}" aria-label="Manage {{ $document->name }}"><i class="fa-solid fa-ellipsis-vertical" aria-hidden="true"></i></a></div></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="institution-table-empty"><i class="fa-regular fa-file-lines" aria-hidden="true"></i><strong>No documents to display</strong><span>Upload a document or adjust the current filters.</span></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('account.partials.institution-record-pagination', ['records' => $documents, 'recordLabel' => 'documents'])
            </section>
            @include('account.partials.institution-document-insights')
        </div>
    </div>
@endsection
