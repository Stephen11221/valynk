@extends('layouts.admin')
@section('title', $solution ? 'Edit Solution' : 'Add Solution')
@section('header_title', $solution ? 'Edit Solution' : 'Add Solution')
@section('header_subtitle', 'Publish on the Child Development page and choose whether to feature the solution on the homepage.')
@section('content')
<div class="max-w-5xl rounded-xl border border-slate-200 bg-white p-5">
    <a href="{{ route('admin.solutions.index') }}" class="text-sm text-indigo-700">← All solutions</a>
    @include('partials.solution-form', [
        'action' => $solution ? route('admin.solutions.update', $solution) : route('admin.solutions.store'),
        'isEditing' => $solution !== null,
        'canPublish' => true,
        'submitLabel' => 'Save solution',
    ])
</div>
@endsection
