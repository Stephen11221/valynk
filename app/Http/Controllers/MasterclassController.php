<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentChild;
use App\Models\MasterclassBooking;
use App\Models\SitePage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterclassController extends Controller
{
    public function landing(): View
    {
        $home = SitePage::query()->firstWhere('slug', 'home') ?? new SitePage(['slug' => 'home']);

        return view('masterclasses.landing', ['sharedCopy' => $home->publicCopy(), ...$this->pricing()]);
    }

    public function index(): View
    {
        return view('masterclasses.index', ['sessions' => $this->sessions(), ...$this->pricing()]);
    }

    public function packages(string $class): View
    {
        return view('masterclasses.packages', [...$this->selection($class), ...$this->pricing()]);
    }

    public function details(Request $request, string $class, string $plan): View
    {
        return view('masterclasses.details', [
            ...$this->selection($class, $plan),
            'draft' => $this->draft($request, $class, $plan),
            ...$this->pricing(),
        ]);
    }

    public function save(Request $request, string $class, string $plan): RedirectResponse
    {
        $this->selection($class, $plan);
        ['plans' => $plans, 'discount' => $discount] = $this->pricing();
        $draft = $this->draft($request, $class, $plan);
        $isGroup = $plan === 'group';

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^\+?[0-9][0-9 ()-]{6,24}$/'],
            'terms' => ['accepted'],
            'updates' => ['sometimes', 'boolean'],
        ];

        if (! $request->user()) {
            if (is_string($request->input('email'))) {
                $request->merge(['email' => Str::lower($request->input('email'))]);
            }
            $rules += [
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
            ];
        }

        $rules += $isGroup ? [
            'organisation' => ['required', 'string', 'max:150'],
            'organisation_type' => ['required', Rule::in(['School', 'Employer', 'Association', 'Other'])],
            'organisation_email' => ['required', 'email', 'max:255'],
            'designation' => ['required', 'string', 'max:120'],
            'beneficiaries' => ['required', 'integer', 'min:1', 'max:10000'],
            'credits_per_beneficiary' => ['required', 'integer', Rule::in([6, 12, 24])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ] : [
            'attendance' => ['required', Rule::in(['live', 'recording'])],
            ...$this->guestRules(),
        ];

        $details = $request->validate($rules);
        $credits = $isGroup ? $details['beneficiaries'] * $details['credits_per_beneficiary'] : $plans[$plan]['credits'];
        $standardAmount = $plans[$isGroup ? 'group' : 'single']['price'] * $credits;
        $amount = $isGroup ? $standardAmount - intdiv($standardAmount * $discount, 100) : $plans[$plan]['price'];

        $wasGuest = ! $request->user();
        $booking = DB::transaction(function () use ($request, $details, $isGroup, $draft, $class, $plan, $credits, $amount, $standardAmount): MasterclassBooking {
            $user = $request->user() ?? User::query()->create([
                'name' => $details['name'],
                'email' => $details['email'],
                'phone' => $details['phone'],
                'account_type' => $isGroup ? 'Institution' : 'Family',
                'password' => $details['password'],
            ]);

            $details['email'] = $user->email;
            unset($details['password']);

            $booking = $draft ? MasterclassBooking::query()->lockForUpdate()->findOrFail($draft->id) : new MasterclassBooking;
            abort_if($draft && $booking->status !== 'draft', 409);
            $booking->fill([
                'user_id' => $user->id,
                'plan' => $plan,
                'session_key' => $class,
                'credits' => $credits,
                'amount' => $amount,
                'standard_amount' => $standardAmount,
                'details' => $details,
            ])->save();

            return $booking;
        });

        if ($wasGuest) {
            Auth::loginUsingId($booking->user_id);
            $request->session()->regenerate();
        }

        return redirect()->route('masterclasses.review', $booking);
    }

    public function review(Request $request, MasterclassBooking $booking): View|RedirectResponse
    {
        $this->owner($request, $booking);

        if (! in_array($booking->status, ['draft', 'pending'], true)) {
            return redirect()->route('masterclasses.status', $booking);
        }

        return view('masterclasses.review', $this->bookingData($booking));
    }

    public function place(Request $request, MasterclassBooking $booking): RedirectResponse
    {
        $this->owner($request, $booking);
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(config('masterclasses.methods')))],
        ]);

        MasterclassBooking::query()->whereKey($booking->id)->whereIn('status', ['draft', 'pending'])->update([
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        return $request->input('destination') === 'dashboard'
            ? redirect()->route('masterclasses.dashboard', ['view' => $booking->plan === 'group' ? 'organisation' : 'family'])
            : redirect()->route('masterclasses.status', $booking);
    }

    public function status(Request $request, MasterclassBooking $booking): View|RedirectResponse
    {
        $this->owner($request, $booking);

        return $booking->status === 'draft'
            ? redirect()->route('masterclasses.review', $booking)
            : view('masterclasses.status', $this->bookingData($booking));
    }

    public function document(Request $request, MasterclassBooking $booking, string $document): View
    {
        $this->owner($request, $booking);
        abort_if($booking->status === 'draft' || ($document === 'receipt' && $booking->status !== 'paid'), 404);

        return view('masterclasses.document', [...$this->bookingData($booking), 'document' => $document]);
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $orders = MasterclassBooking::query()->where('user_id', $user->id)->latest()->get();
        $groups = $orders->where('plan', 'group');
        $group = $groups->first(fn (MasterclassBooking $booking): bool => $booking->id === $request->query('sponsorship'))
            ?? $groups->first(fn (MasterclassBooking $booking): bool => $booking->isActive()) ?? $groups->first();
        $passes = $orders->where('status', 'paid')->where('plan', '!=', 'group');
        $sponsored = MasterclassBooking::query()->whereIn('id', DB::table('masterclass_beneficiaries')
            ->select('booking_id')->where('user_id', $user->id))->get();
        $passes = $passes->concat($sponsored)->filter(fn (MasterclassBooking $booking): bool => $booking->isActive());
        $accesses = DB::table('masterclass_accesses')->where('user_id', $user->id)
            ->whereIn('booking_id', $passes->pluck('id'))->get()->groupBy('booking_id');
        $organisation = $request->query('view') === 'organisation'
            || ($user->account_type === 'Institution' && $request->query('view') !== 'family');

        return view('masterclasses.dashboard', [
            'orders' => $orders,
            'group' => $group,
            'groups' => $groups,
            'passes' => $passes,
            'accesses' => $accesses,
            'organisation' => $organisation,
            'sessions' => $this->sessions(),
            'plans' => config('masterclasses.plans'),
            'children' => $organisation ? collect() : DevelopmentChild::query()->where('user_id', $user->id)->latest()->get(),
            'beneficiaries' => $organisation && $group?->isActive()
                ? $group->beneficiaries()->join('users', 'users.id', '=', 'masterclass_beneficiaries.user_id')
                    ->select('users.name', 'masterclass_beneficiaries.created_at')->orderBy('users.name')->paginate(20)
                : null,
            'used' => $organisation && $group ? $group->accesses()->count() : 0,
            'registered' => $organisation && $group ? $group->beneficiaries()->count() : 0,
            'participating' => $organisation && $group ? $group->accesses()->distinct()->count('user_id') : 0,
        ]);
    }

    public function guest(Request $request, MasterclassBooking $booking): RedirectResponse
    {
        $this->owner($request, $booking);
        abort_unless($booking->plan !== 'group' && $booking->isActive(), 404);
        $guest = $request->validate($this->guestRules());

        DB::transaction(function () use ($booking, $guest): void {
            $booking->refreshForUpdate();
            $booking->details = array_replace($booking->details, $guest, ['guest_version' => Str::random(24)]);
            $booking->save();
        });

        return back()->with('status', 'Gifted access details saved.');
    }

    public function gift(Request $request, MasterclassBooking $booking, string $class): RedirectResponse
    {
        abort_unless($booking->plan !== 'group' && $booking->isActive()
            && $request->user()->id !== $booking->user_id
            && strcasecmp($request->user()->email, $booking->details['guest_email'] ?? '') === 0
            && $request->query('version') === ($booking->details['guest_version'] ?? 'initial')
            && $booking->accesses()->where('user_id', $booking->user_id)->where('session_key', $class)->exists(), 404);

        $session = $this->selection($class)['event'];
        $mode = now()->lt($session['end']) ? 'live' : 'recording';
        $url = $this->sessionUrl($session, $mode);
        abort_unless($url, 404);

        return redirect()->away($url);
    }

    public function sponsorship(string $code): View
    {
        return view('masterclasses.sponsorship', ['booking' => $this->activeSponsor($code)]);
    }

    public function claim(Request $request, string $code): RedirectResponse
    {
        DB::transaction(function () use ($request, $code): void {
            $booking = $this->activeSponsor($code, lock: true);
            $userId = $request->user()->id;
            abort_if($booking->user_id === $userId, 403);

            if ($booking->beneficiaries()->where('user_id', $userId)->exists()) {
                return;
            }

            abort_if($booking->beneficiaries()->count() >= $booking->details['beneficiaries'], 409, 'All sponsored places have been claimed.');
            $booking->beneficiaries()->insert(['booking_id' => $booking->id, 'user_id' => $userId, 'created_at' => now()]);
        }, 3);

        return redirect()->route('masterclasses.dashboard', ['view' => 'family'])->with('status', 'Your sponsored credits are available.');
    }

    public function access(Request $request, MasterclassBooking $booking, string $class, string $mode): RedirectResponse
    {
        $session = $this->selection($class)['event'];
        $userId = $request->user()->id;

        DB::transaction(function () use ($booking, $userId, $class, $mode, $session): void {
            $booking->refreshForUpdate();
            abort_unless($booking->plan === 'group'
                ? $booking->beneficiaries()->where('user_id', $userId)->exists()
                : $booking->user_id === $userId, 404);
            abort_unless($booking->isActive() && ($booking->plan !== 'single' || $booking->session_key === $class), 404);
            abort_unless($this->sessionUrl($session, $mode), 404, 'Session access is currently unavailable.');

            if (! $booking->accesses()->where('user_id', $userId)->where('session_key', $class)->exists()) {
                abort_unless($booking->availableCredits($userId) > 0, 409, 'You have no credits left for this pass.');
                $booking->accesses()->insert([
                    'booking_id' => $booking->id, 'user_id' => $userId, 'session_key' => $class, 'created_at' => now(),
                ]);
            }
        }, 3);

        return redirect()->away($session[$mode.'_url']);
    }

    public function calendar(string $class): Response
    {
        $session = $this->selection($class)['event'];
        $utcFormat = fn (Carbon $date): string => $date->copy()->utc()->format('Ymd\THis\Z');
        $lines = [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//VALYNK//Masterclasses//EN', 'BEGIN:VEVENT',
            'UID:'.$class.'-'.$session['start']->format('Ymd').'@valynk.com',
            'DTSTAMP:'.$utcFormat(now()),
            'DTSTART:'.$utcFormat($session['start']),
            'DTEND:'.$utcFormat($session['end']),
            'SUMMARY:'.$session['title'],
            'URL:'.route('masterclasses.packages', $class),
            'END:VEVENT', 'END:VCALENDAR', '',
        ];

        return response(implode("\r\n", $lines), 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$class.'.ics"',
        ]);
    }

    private function sessionUrl(array $session, string $mode): ?string
    {
        $url = $session[$mode.'_url'] ?? null;
        $available = $mode === 'live'
            ? now()->betweenIncluded($session['start']->copy()->subMinutes(15), $session['end'])
            : now()->gte($session['end']);

        return $available && is_string($url) && str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL)
            ? $url : null;
    }

    private function sessions(): array
    {
        return collect(config('masterclasses.sessions'))->map(function (array $session): array {
            foreach (['start', 'end'] as $field) {
                $session[$field] = Carbon::parse($session[$field], 'Africa/Nairobi');
            }

            $session['live_available'] = filled($this->sessionUrl($session, 'live'));
            $session['recording_available'] = filled($this->sessionUrl($session, 'recording'));

            return $session;
        })->sortBy('start')->all();
    }

    /** @return array{plans: array<string, array<string, mixed>>, discount: int} */
    private function pricing(): array
    {
        $page = SitePage::query()->firstWhere('slug', 'pricing') ?? new SitePage;
        $rates = $page->masterclassRates();
        $plans = config('masterclasses.plans');

        foreach (array_keys($plans) as $key) {
            $plans[$key]['price'] = $rates[$key];
        }

        return ['plans' => $plans, 'discount' => $rates['group_discount']];
    }

    private function selection(string $class, ?string $plan = null): array
    {
        $event = $this->sessions()[$class] ?? null;
        $plans = config('masterclasses.plans');
        abort_unless($event && ($plan === null || isset($plans[$plan])), 404);

        return compact('class', 'event', 'plans', 'plan');
    }

    private function owner(Request $request, MasterclassBooking $booking): void
    {
        abort_unless($request->user()->id === $booking->user_id, 404);
    }

    private function draft(Request $request, string $class, string $plan): ?MasterclassBooking
    {
        if ($request->query('draft') === null) {
            return null;
        }

        $draftId = $request->query('draft');
        abort_unless(is_string($draftId) && Str::isUuid($draftId), 404);

        return MasterclassBooking::query()->where('user_id', $request->user()?->id)
            ->where('session_key', $class)->where('plan', $plan)->where('status', 'draft')
            ->findOrFail($draftId);
    }

    private function bookingData(MasterclassBooking $booking): array
    {
        return [...$this->selection($booking->session_key, $booking->plan), 'booking' => $booking, 'methods' => config('masterclasses.methods')];
    }

    private function guestRules(): array
    {
        return [
            'guest_name' => ['nullable', 'string', 'max:120'],
            'guest_email' => ['nullable', 'email', 'max:255'],
            'guest_phone' => ['nullable', 'regex:/^\+?[0-9][0-9 ()-]{6,24}$/'],
        ];
    }

    private function activeSponsor(string $code, bool $lock = false): MasterclassBooking
    {
        return MasterclassBooking::query()->where('access_code', $code)->where('plan', 'group')
            ->where('status', 'paid')->where('expires_at', '>', now())
            ->when($lock, fn ($query) => $query->lockForUpdate())->firstOrFail();
    }
}
