@extends('layouts.institution')

@php
    use App\Models\InstitutionDocument;

    $title = $record->exists ? 'Manage Document' : 'Upload Document';
    $indexUrl = route('account.institution.documents.index');
    $fields = [
        'name' => ['Document name (optional)', 'text', 180, false],
        'category' => ['Category', 'select', InstitutionDocument::CATEGORIES, true],
        'institution_folder_id' => ['Folder', 'select', $folders, false],
        'institution_program_id' => ['Program', 'select', $programs, false],
    ];
@endphp

@section('title', $title)
@section('body-class', 'institution-records')
@section('institution-records-header', 'true')
@section('hide-floating-chat', 'true')

@section('content')
    <div class="institution-workspace">
        <header class="institution-page-heading institution-records-heading">
            <div class="institution-heading-label"><button class="institution-menu-toggle" type="button" aria-label="Open institution navigation" aria-expanded="false" aria-controls="institution-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button><h1>{{ $title }}</h1></div>
            <a class="institution-outline-button" href="{{ $indexUrl }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Documents</a>
        </header>
        @if ($errors->any())
            <ul role="alert" class="mb-4 rounded-lg bg-rose-50 p-3 text-rose-800">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        @endif
        <section class="institution-panel institution-record-editor">
            <form method="POST" enctype="multipart/form-data" action="{{ $record->exists ? route('account.institution.documents.update', $record) : route('account.institution.documents.store') }}">
                @csrf
                @if ($record->exists) @method('PUT') @endif
                <div class="institution-editor-fields">
                    @unless ($record->exists)
                        <label class="institution-editor-field"><span>Choose a file</span><input type="file" name="document" required accept=".{{ implode(',.', InstitutionDocument::EXTENSIONS) }}"><small>PDF, Word, Excel, PowerPoint, or image. Maximum {{ \Illuminate\Support\Number::fileSize($uploadLimit * 1024, precision: 1) }}.</small></label>
                    @endunless
                    @foreach ($fields as $field => [$label, $type, $constraint, $required])
                        @include('account.partials.institution-record-field')
                    @endforeach
                </div>
                <div class="institution-editor-actions">
                    <button class="institution-primary-button" type="submit">{{ $record->exists ? 'Save Changes' : 'Upload Document' }}</button>
                    <a class="institution-outline-button" href="{{ route('account.institution.documents.folders') }}">Manage Folders</a>
                </div>
            </form>
            @if ($record->exists)
                <div class="institution-editor-match">
                    <h2 class="mb-2 text-base font-bold">Share in a Conversation</h2>
                    @if ($threads->isEmpty())
                        <a class="institution-clear-filters" href="{{ route('account.institution.messages.create') }}">Start a conversation to share this document.</a>
                    @else
                        <form method="POST" action="{{ route('account.institution.documents.share', $record) }}" class="flex flex-wrap items-end gap-3">
                            @csrf
                            <label class="institution-editor-field">Conversation<select name="conversation" required><option value="">Select a conversation</option>
                                @foreach ($threads as $thread)<option value="{{ $thread->id }}">{{ $thread->recipient->name }}</option>@endforeach
                            </select></label>
                            <button type="submit" class="institution-outline-button"><i class="fa-solid fa-share" aria-hidden="true"></i> Share Document</button>
                        </form>
                    @endif
                </div>
                <div class="institution-editor-match flex flex-wrap gap-3">
                    <a class="institution-outline-button" href="{{ route('account.institution.documents.download', $record) }}"><i class="fa-solid fa-download" aria-hidden="true"></i> Download</a>
                    <form method="POST" action="{{ route('account.institution.documents.destroy', $record) }}" onsubmit="return window.confirm('Remove this document from your library? Copies shared in conversations remain available.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="institution-outline-button text-rose-700"><i class="fa-regular fa-trash-can" aria-hidden="true"></i> Remove Document</button>
                    </form>
                </div>
            @endif
        </section>
    </div>
@endsection
