<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\InstitutionConversation;
use App\Models\InstitutionProgram;
use App\Models\User;
use App\Notifications\InstitutionActivity;
use App\Notifications\ProviderActivity;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class InstitutionInboxController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $isInstitution = $user->account_type === 'Institution';
        $isProvider = $user->account_type === 'Provider';
        $providerPortal = $isProvider && $request->routeIs('account.provider.section');
        if ($isInstitution && $request->routeIs('account.inbox.index')) {
            return redirect()->route('account.institution.messages.index', $request->query());
        }

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'month' => ['nullable', 'date_format:Y-m'],
            'tab' => ['nullable', Rule::in(['unread', 'provider', 'parent', 'support', 'archived'])],
            'thread' => ['nullable', 'string', 'max:19', 'regex:/^(support|[0-9]+)$/'],
        ]);
        $selected = $filters['thread'] ?? null;
        $active = null;
        $messages = null;
        $files = collect();

        if ($selected === 'support') {
            abort_unless($isInstitution || $isProvider, 404);
            $messages = $user->supportMessages()->orderByDesc('id')->paginate(40, pageName: 'history');
            $this->supportIncoming($user)->where('id', '<=', $messages->getCollection()->max('id') ?? 0)
                ->whereNull('read_at')->update(['read_at' => now()]);
        } elseif ($selected !== null) {
            $active = $this->conversations($user)->with(['institution', 'recipient', 'program'])->findOrFail($selected);
            $messages = $active->messages()->orderByDesc('id')->paginate(40, pageName: 'history');
            $active->messages()->where('sender_id', '!=', $user->id)->whereNull('read_at')
                ->where('id', '<=', $messages->getCollection()->max('id') ?? 0)->update(['read_at' => now()]);
            $files = $active->messages()->whereNotNull('attachment_path')->orderByDesc('id')->limit(10)->get();
        }

        $messages?->appends($filters);
        $search = $filters['q'] ?? '';
        $inbox = $this->conversations($user)->with(['institution', 'recipient', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn (Builder $query): Builder => $query->where('sender_id', '!=', $user->id)->whereNull('read_at')]);
        if ($search !== '') {
            $pattern = '%'.$search.'%';
            $inbox->withExists(['messages as has_search_match' => fn (Builder $query): Builder => $query
                ->where(fn (Builder $message): Builder => $message->whereLike('body', $pattern)->orWhereLike('attachment_name', $pattern))]);
        }
        if ($month = $filters['month'] ?? null) {
            $dates = $this->monthBounds($month);
            $inbox->whereHas('messages', fn (Builder $query): Builder => $query->where('created_at', '>=', $dates[0])->where('created_at', '<', $dates[1]));
        }
        $items = $inbox->get()->map(function (InstitutionConversation $conversation) use ($user, $isInstitution, $isProvider): array {
            $contact = $conversation->institution_id === $user->id ? $conversation->recipient : $conversation->institution;

            return [
                'key' => (string) $conversation->id, 'name' => $contact->name,
                'type' => match ($contact->account_type) {
                    'Provider' => 'provider', 'Family' => 'parent', default => 'institution'
                },
                'preview' => $conversation->latestMessage?->body ?? $conversation->latestMessage?->attachment_name,
                'at' => $conversation->latestMessage?->created_at,
                'unread' => (int) $conversation->unread_count,
                'muted' => $isInstitution && $conversation->is_muted,
                'important' => $isInstitution && $conversation->is_important,
                'archived' => ($isInstitution && $conversation->is_archived) || ($isProvider && $conversation->recipient_archived_at !== null),
                'matches_message' => (bool) $conversation->has_search_match,
            ];
        });

        if ($isInstitution || $isProvider) {
            $support = $user->supportMessages();
            if (isset($dates)) {
                $support->where('created_at', '>=', $dates[0])->where('created_at', '<', $dates[1]);
            }
            $lastSupport = $support->orderByDesc('id')->first();
            if ($lastSupport || ! isset($dates)) {
                $items->push([
                    'key' => 'support', 'name' => 'VALYNK Support', 'type' => 'support',
                    'preview' => $lastSupport?->body, 'at' => $lastSupport?->created_at,
                    'unread' => $this->supportIncoming($user)->whereNull('read_at')->count(),
                    'muted' => false, 'important' => false, 'archived' => false,
                    'matches_message' => $search !== '' && $user->supportMessages()->whereLike('body', '%'.$search.'%')->exists(),
                ]);
            }
        }

        $current = $items->reject(fn (array $item): bool => $item['archived'] || $item['at'] === null);
        $counts = [
            'total' => $current->count(),
            'unread' => $current->filter(fn (array $item): bool => $item['unread'] > 0 && ! $item['muted'])->count(),
            'provider' => $current->where('type', 'provider')->count(),
            'parent' => $current->where('type', 'parent')->count(),
            'support' => $current->where('type', 'support')->count(),
        ];
        $tab = $filters['tab'] ?? '';
        $visible = $items->filter(function (array $item) use ($tab, $search): bool {
            $matchesTab = match ($tab) {
                'archived' => $item['archived'],
                'unread' => ! $item['archived'] && $item['unread'] > 0,
                '' => ! $item['archived'],
                default => ! $item['archived'] && $item['type'] === $tab,
            };

            return $matchesTab && ($search === '' || $item['matches_message'] || mb_stripos($item['name'], $search) !== false);
        })->sortByDesc(fn (array $item): array => [$item['important'], $item['at']?->timestamp ?? 0])->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $threads = new LengthAwarePaginator($visible->forPage($page, 8), $visible->count(), 8, $page, [
            'path' => $request->url(), 'query' => $filters,
        ]);

        return view('account.institution-messages', compact('user', 'isInstitution', 'isProvider', 'providerPortal', 'filters', 'selected', 'active', 'messages', 'files', 'counts', 'threads') + ['section' => 'messages']);
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $programs = $user->institutionPrograms()->orderBy('name')->pluck('name', 'id');

        return view('account.institution-message-create', compact('user', 'programs') + ['section' => 'messages']);
    }

    public function start(Request $request): RedirectResponse
    {
        $user = $request->user();
        $contact = $request->validate([
            'recipient_type' => ['required', Rule::in(['Provider', 'Family', 'Support'])],
            'email' => ['exclude_if:recipient_type,Support', 'required', 'email', 'max:255'],
            'institution_program_id' => ['exclude_if:recipient_type,Support', 'nullable', 'integer', Rule::exists(InstitutionProgram::class, 'id')->where('user_id', $user->id)],
        ]);
        if ($contact['recipient_type'] === 'Support') {
            $request->validate(['attachment' => ['prohibited']]);

            return $this->support($request);
        }

        $message = $this->validateMessage($request);
        $recipient = User::query()->where('email', $contact['email'])->where('account_type', $contact['recipient_type'])->where('is_admin', false)->first();
        if (! $recipient) {
            throw ValidationException::withMessages(['email' => 'No account matches that email and recipient type.']);
        }

        $thread = $this->append($user, $message, fn (): InstitutionConversation => InstitutionConversation::query()->firstOrCreate(
            ['institution_id' => $user->id, 'recipient_id' => $recipient->id],
            ['institution_program_id' => $contact['institution_program_id'] ?? null],
        ), restore: true);

        return $this->opened($user, (string) $thread->id);
    }

    public function support(Request $request): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $user = $request->user();
        $user->supportMessages()->create(['sender_id' => $user->id, 'body' => $data['body']]);

        return $this->opened($user, 'support', providerPortal: $request->routeIs('account.provider.messages.support'));
    }

    public function send(Request $request, int $conversation): RedirectResponse
    {
        $user = $request->user();
        $thread = $this->conversations($user)->findOrFail($conversation);
        $this->append($user, $this->validateMessage($request), fn (): InstitutionConversation => $thread);

        return $this->opened($user, (string) $thread->id, providerPortal: $request->routeIs('account.provider.messages.send'));
    }

    public function archiveForRecipient(Request $request, int $conversation): RedirectResponse
    {
        $data = $request->validate(['archived' => ['required', 'boolean']]);
        $thread = $this->conversations($request->user())->findOrFail($conversation);
        $thread->update(['recipient_archived_at' => $data['archived'] ? now() : null]);

        return to_route('account.provider.section', ['section' => 'messages', 'tab' => $data['archived'] ? 'archived' : null])
            ->with('status', $data['archived'] ? 'Conversation archived.' : 'Conversation restored.');
    }

    public function download(Request $request, int $conversation, int $message): StreamedResponse
    {
        $thread = $this->conversations($request->user())->findOrFail($conversation);
        $file = $thread->messages()->whereNotNull('attachment_path')->findOrFail($message);
        abort_unless(Storage::disk('local')->exists($file->attachment_path), 404);

        return Storage::disk('local')->download($file->attachment_path, $file->attachment_name, [
            'Content-Type' => 'application/octet-stream', 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store',
        ]);
    }

    public function preferences(Request $request, int $conversation): RedirectResponse
    {
        $user = $request->user();
        $thread = $this->conversations($user)->findOrFail($conversation);
        $data = $request->validate([
            'preference' => ['required', Rule::in(['is_important', 'is_muted', 'is_archived'])],
            'enabled' => ['required', 'boolean'],
        ]);
        $thread->update([$data['preference'] => $data['enabled']]);
        if ($data['preference'] === 'is_archived' && $data['enabled']) {
            return redirect()->route('account.institution.messages.index')->with('status', 'Conversation archived.');
        }

        return $this->opened($user, (string) $thread->id);
    }

    /** @return Builder<InstitutionConversation> */
    private function conversations(User $user): Builder
    {
        return InstitutionConversation::query()->where(function (Builder $query) use ($user): void {
            $query->where($user->account_type === 'Institution' ? 'institution_id' : 'recipient_id', $user->id);
            if ($user->account_type === 'Family') {
                $query->orWhere(fn (Builder $query) => $query->where('institution_id', $user->id)
                    ->whereHas('recipient', fn (Builder $query) => $query->where('account_type', 'Provider')));
            }
        });
    }

    private function supportIncoming(User $user): Builder
    {
        return $user->supportMessages()->getQuery()
            ->where(fn (Builder $query): Builder => $query->where('sender_id', '!=', $user->id)->orWhereNull('sender_id'));
    }

    /** @return array{CarbonImmutable, CarbonImmutable} */
    private function monthBounds(string $month): array
    {
        $start = CarbonImmutable::parse($month.'-01', 'Africa/Nairobi');

        return [$start->utc(), $start->addMonth()->utc()];
    }

    /** @return array<string, mixed> */
    private function validateMessage(Request $request): array
    {
        return $request->validate([
            'body' => ['nullable', 'required_without:attachment', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,docx,xlsx', 'max:5120'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  Closure(): InstitutionConversation  $resolveThread
     */
    private function append(User $user, array $data, Closure $resolveThread, bool $restore = false): InstitutionConversation
    {
        $attachment = $data['attachment'] ?? null;
        $path = null;
        try {
            return DB::transaction(function () use ($resolveThread, $user, $data, $attachment, &$path, $restore): InstitutionConversation {
                $thread = $resolveThread();
                if ($attachment) {
                    $path = $attachment->store('institution-messages/'.$thread->id, 'local');
                    if (! $path) {
                        throw ValidationException::withMessages(['attachment' => 'The file could not be saved. Please try again.']);
                    }
                }
                if ($restore) {
                    $thread->update(['is_archived' => false]);
                }
                $thread->messages()->create([
                    'sender_id' => $user->id,
                    'body' => $data['body'] ?? null,
                    'attachment_path' => $path,
                    'attachment_name' => $attachment ? Str::limit(preg_replace('/[\r\n]/', '', basename(str_replace('\\', '/', $attachment->getClientOriginalName()))), 150, '') : null,
                    'attachment_size' => $attachment?->getSize(),
                ]);
                if ($user->id === $thread->institution_id && $thread->recipient->can('manage-provider') && ! $thread->recipient_archived_at) {
                    $thread->recipient->notify(new ProviderActivity('message', 'New conversation message',
                        route('account.provider.section', ['section' => 'messages', 'thread' => $thread->id])));
                } elseif ($user->id !== $thread->institution_id && $thread->institution->account_type === 'Institution' && ! $thread->is_muted && ! $thread->is_archived) {
                    InstitutionActivity::record($thread->institution, 'message', 'New conversation reply', $user->name.' replied to your conversation.',
                        route('account.institution.messages.index', ['thread' => $thread->id]));
                }

                return $thread;
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }
    }

    private function opened(User $user, string $thread, bool $providerPortal = false): RedirectResponse
    {
        if ($providerPortal) {
            return to_route('account.provider.section', ['section' => 'messages', 'thread' => $thread]);
        }

        return redirect()->route($user->account_type === 'Institution' ? 'account.institution.messages.index' : 'account.inbox.index', ['thread' => $thread]);
    }
}
