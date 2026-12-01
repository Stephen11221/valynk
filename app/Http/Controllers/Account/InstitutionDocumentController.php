<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionConversation;
use App\Models\InstitutionDocument;
use App\Models\InstitutionFolder;
use App\Models\InstitutionProgram;
use App\Notifications\InstitutionActivity;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class InstitutionDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'folder' => ['nullable', 'integer', Rule::exists(InstitutionFolder::class, 'id')->where('user_id', $user->id)],
            'category' => ['nullable', Rule::in(array_keys(InstitutionDocument::CATEGORIES))],
            'type' => ['nullable', Rule::in(array_diff(InstitutionDocument::EXTENSIONS, ['jpeg']))],
            'program' => ['nullable', 'integer', Rule::exists(InstitutionProgram::class, 'id')->where('user_id', $user->id)],
            'month' => ['nullable', 'date_format:Y-m'],
            'sort' => ['nullable', Rule::in(['recent', 'oldest', 'name', 'size'])],
            'per_page' => ['nullable', Rule::in([10, 25, 50])],
        ]);
        $library = $user->institutionDocuments()->getQuery();
        $folders = $user->institutionFolders()->withCount('documents')->orderBy('name')->get();
        $programs = $user->institutionPrograms()->orderBy('name')->pluck('name', 'id');
        $totals = (clone $library)->selectRaw('COUNT(*) AS files, COALESCE(SUM(size), 0) AS bytes, COALESCE(SUM(download_count), 0) AS downloads, COUNT(shared_at) AS shared')->first();
        $categoryCounts = (clone $library)->selectRaw('category, COUNT(*) AS total')->groupBy('category')->pluck('total', 'category');
        $typeSizes = (clone $library)->selectRaw('extension, SUM(size) AS total')->groupBy('extension')->orderByDesc('total')->orderBy('extension')->pluck('total', 'extension');
        $recent = (clone $library)->latest()->orderByDesc('id')->limit(5)->get();
        if ($month = $filters['month'] ?? null) {
            $start = CarbonImmutable::parse($month.'-01', 'Africa/Nairobi');
            $library->where('created_at', '>=', $start->utc())->where('created_at', '<', $start->addMonth()->utc());
        }
        foreach (['folder' => 'institution_folder_id', 'category' => 'category', 'type' => 'extension', 'program' => 'institution_program_id'] as $filter => $column) {
            if (filled($filters[$filter] ?? null)) {
                $library->where($column, $filters[$filter]);
            }
        }
        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $library->where(fn (Builder $query): Builder => $query->whereLike('name', $search)
                ->orWhereHas('program', fn (Builder $program): Builder => $program->whereLike('name', $search)));
        }
        [$column, $direction] = match ($filters['sort'] ?? 'recent') {
            'oldest' => ['created_at', 'asc'],
            'name' => ['name', 'asc'],
            'size' => ['size', 'desc'],
            default => ['created_at', 'desc'],
        };
        $documents = $library->with(['folder', 'program'])->orderBy($column, $direction)->orderByDesc('id')
            ->paginate((int) ($filters['per_page'] ?? 10))->appends($filters);

        return view('account.institution-documents', compact('user', 'filters', 'folders', 'programs', 'totals', 'categoryCounts', 'typeSizes', 'recent', 'documents') + ['section' => 'documents']);
    }

    public function create(Request $request): View
    {
        $folder = $request->validate([
            'folder' => ['nullable', 'integer', Rule::exists(InstitutionFolder::class, 'id')->where('user_id', $request->user()->id)],
        ])['folder'] ?? null;

        return $this->form($request, new InstitutionDocument(['category' => 'other', 'institution_folder_id' => $folder]));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $this->attributes($request);
        $types = implode(',', InstitutionDocument::EXTENSIONS);
        $file = $request->validate(['document' => ['required', 'file', 'mimes:'.$types, 'extensions:'.$types, 'max:'.$this->uploadLimit()]])['document'];
        $extension = strtolower($file->getClientOriginalExtension());
        $data['name'] ??= $this->filename($file->getClientOriginalName());
        $path = $file->store('institution-documents/'.$user->id, 'local');
        if (! $path) {
            throw ValidationException::withMessages(['document' => 'The file could not be saved. Please try again.']);
        }
        try {
            DB::transaction(function () use ($data, $extension, $file, $path, $user): void {
                $document = $user->institutionDocuments()->create($data + [
                    'extension' => $extension === 'jpeg' ? 'jpg' : $extension,
                    'size' => $file->getSize(),
                    'path' => $path,
                ]);
                InstitutionActivity::record($user, 'document', 'New document uploaded', $document->name.' was added to your library.', route('account.institution.documents.edit', $document));
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return $this->redirect('Document uploaded.');
    }

    public function edit(Request $request, int $document): View
    {
        return $this->form($request, $request->user()->institutionDocuments()->findOrFail($document));
    }

    public function update(Request $request, int $document): RedirectResponse
    {
        $record = $request->user()->institutionDocuments()->findOrFail($document);
        $data = $this->attributes($request);
        $data['name'] ??= $record->name;
        $record->update($data);

        return $this->redirect('Document updated.');
    }

    public function folders(Request $request): View
    {
        $user = $request->user();
        $folders = $user->institutionFolders()->withCount('documents')->orderBy('name')->paginate(12);

        return view('account.institution-document-folders', compact('user', 'folders') + ['section' => 'documents']);
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique(InstitutionFolder::class, 'name')->where('user_id', $user->id)],
        ]);
        $user->institutionFolders()->create($data);

        return redirect()->route('account.institution.documents.folders')->with('status', 'Folder created.');
    }

    public function download(Request $request, int $document): StreamedResponse
    {
        $record = $request->user()->institutionDocuments()->findOrFail($document);
        abort_unless(Storage::disk('local')->exists($record->path), 404);
        $record->increment('download_count', 1);

        return Storage::disk('local')->download($record->path, $this->downloadName($record), [
            'Content-Type' => 'application/octet-stream', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store',
        ]);
    }

    public function share(Request $request, int $document): RedirectResponse
    {
        $user = $request->user();
        $record = $user->institutionDocuments()->findOrFail($document);
        $data = $request->validate([
            'conversation' => ['required', 'integer', Rule::exists(InstitutionConversation::class, 'id')->where('institution_id', $user->id)->where('is_archived', 0)],
        ]);
        $thread = InstitutionConversation::query()->where('institution_id', $user->id)->where('is_archived', false)->findOrFail($data['conversation']);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($record->path), 404);
        $copy = 'institution-messages/'.$thread->id.'/'.Str::uuid().'.'.$record->extension;
        if (! $disk->copy($record->path, $copy)) {
            throw ValidationException::withMessages(['conversation' => 'The file could not be shared. Please try again.']);
        }
        try {
            DB::transaction(function () use ($thread, $user, $record, $copy): void {
                $thread->messages()->create([
                    'sender_id' => $user->id, 'body' => null, 'attachment_path' => $copy,
                    'attachment_name' => $this->downloadName($record), 'attachment_size' => $record->size,
                ]);
                $record->forceFill(['shared_at' => now()])->save();
                InstitutionActivity::record($user, 'document', 'Document shared', $record->name.' was shared in a conversation.',
                    route('account.institution.messages.index', ['thread' => $thread->id]));
            });
        } catch (Throwable $exception) {
            $disk->delete($copy);
            throw $exception;
        }

        return redirect()->route('account.institution.messages.index', ['thread' => $thread->id])->with('status', 'Document shared in the conversation.');
    }

    public function destroy(Request $request, int $document): RedirectResponse
    {
        $record = $request->user()->institutionDocuments()->findOrFail($document);
        $disk = Storage::disk('local');
        $original = $record->path;
        $temporary = $disk->exists($original) ? 'institution-documents/removal/'.Str::uuid() : null;
        if ($temporary && ! $disk->move($original, $temporary)) {
            throw ValidationException::withMessages(['document' => 'The file could not be removed. Please try again.']);
        }
        try {
            $record->delete();
        } catch (Throwable $exception) {
            if ($temporary) {
                $disk->move($temporary, $original);
            }
            throw $exception;
        }
        if ($temporary) {
            $disk->delete($temporary);
        }

        return $this->redirect('Document removed from your library.');
    }

    private function form(Request $request, InstitutionDocument $record): View
    {
        $user = $request->user();
        $folders = $user->institutionFolders()->orderBy('name')->pluck('name', 'id');
        $programs = $user->institutionPrograms()->orderBy('name')->pluck('name', 'id');
        $threads = $record->exists
            ? InstitutionConversation::query()->where('institution_id', $user->id)->where('is_archived', false)->with('recipient')->orderBy('id')->get()
            : collect();
        $uploadLimit = $this->uploadLimit();

        return view('account.institution-document-form', compact('user', 'record', 'folders', 'programs', 'threads', 'uploadLimit') + ['section' => 'documents']);
    }

    /** @return array<string, mixed> */
    private function attributes(Request $request): array
    {
        $userId = $request->user()->id;

        return $request->validate([
            'name' => ['nullable', 'string', 'max:180'],
            'category' => ['required', Rule::in(array_keys(InstitutionDocument::CATEGORIES))],
            'institution_folder_id' => ['nullable', 'integer', Rule::exists(InstitutionFolder::class, 'id')->where('user_id', $userId)],
            'institution_program_id' => ['nullable', 'integer', Rule::exists(InstitutionProgram::class, 'id')->where('user_id', $userId)],
        ]);
    }

    private function downloadName(InstitutionDocument $record): string
    {
        $name = $this->filename($record->name);

        return str_ends_with(strtolower($name), '.'.$record->extension)
            || ($record->extension === 'jpg' && str_ends_with(strtolower($name), '.jpeg')) ? $name : $name.'.'.$record->extension;
    }

    private function filename(string $name): string
    {
        return Str::limit(trim(preg_replace('/[\x00-\x1F\x7F]/', '', basename(str_replace('\\', '/', $name)))), 180, '') ?: 'Document';
    }

    private function uploadLimit(): int
    {
        $limits = [10240];
        foreach (['upload_max_filesize', 'post_max_size'] as $setting) {
            $bytes = ini_parse_quantity((string) ini_get($setting));
            if ($bytes > 0) {
                $limits[] = max(1, (int) floor($bytes / 1024) - ($setting === 'post_max_size' ? 64 : 0));
            }
        }

        return min($limits);
    }

    private function redirect(string $message): RedirectResponse
    {
        return redirect()->route('account.institution.documents.index')->with('status', $message);
    }
}
