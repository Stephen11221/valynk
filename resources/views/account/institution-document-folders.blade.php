@extends('layouts.institution')

@section('title', 'Document Folders')
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@section('content')
    <div class="institution-workspace">
        <header class="institution-page-heading institution-records-heading">
            <div class="institution-heading-label"><button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button><h1>Document Folders</h1></div>
            <a class="institution-outline-button" href="{{ route('account.institution.documents.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Documents</a>
        </header>
        @include('account.partials.status')
        <section class="institution-panel">
            <form method="POST" action="{{ route('account.institution.documents.folders.store') }}" class="mb-4 flex flex-wrap items-end gap-3">
                @csrf
                <label class="institution-editor-field">Folder name<input name="name" required maxlength="100" value="{{ is_string(old('name')) ? old('name') : '' }}">@error('name')<small class="institution-field-error">{{ $message }}</small>@enderror</label>
                <button type="submit" class="institution-primary-button"><i class="fa-solid fa-folder-plus" aria-hidden="true"></i> Create Folder</button>
            </form>
            <div class="institution-folder-gallery institution-folder-tray">
                @forelse ($folders as $folder)
                    <a href="{{ route('account.institution.documents.index', ['folder' => $folder->id]) }}"><span class="institution-document-icon" data-file="folder"><i class="fa-regular fa-folder" aria-hidden="true"></i></span><span><strong>{{ $folder->name }}</strong><small>{{ number_format($folder->documents_count) }} {{ Str::plural('file', $folder->documents_count) }}</small></span></a>
                @empty
                    <p>No folders yet.</p>
                @endforelse
            </div>
            @if ($folders->hasPages())<div class="mt-4">{{ $folders->links() }}</div>@endif
        </section>
    </div>
@endsection
