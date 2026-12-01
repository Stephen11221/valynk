<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InstitutionSessions
{
    public function available(): bool
    {
        return config('session.driver') === 'database';
    }

    /** @return Collection<int, array{current: bool, device: string, browser: string, icon: string, ip: string, last_activity: CarbonImmutable, handle: string|null}> */
    public function list(Request $request): Collection
    {
        $currentId = $request->session()->getId();
        $sessions = $this->available()
            ? $this->active($request)->latest('last_activity')->get(['id', 'ip_address', 'user_agent', 'last_activity'])
            : collect();
        $current = $sessions->firstWhere('id', $currentId) ?? (object) [
            'id' => $currentId, 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent(), 'last_activity' => now()->timestamp,
        ];

        return $sessions->reject(fn (object $row): bool => $row->id === $currentId)->prepend($current)
            ->map(function (object $row) use ($currentId): array {
                $current = $row->id === $currentId;
                $agent = (string) $row->user_agent;
                $device = match (true) {
                    str_contains($agent, 'Android') => 'Android',
                    str_contains($agent, 'iPhone') => 'iPhone',
                    str_contains($agent, 'iPad') => 'iPad',
                    str_contains($agent, 'Windows') => 'Windows',
                    str_contains($agent, 'Macintosh') => 'macOS',
                    str_contains($agent, 'Linux') => 'Linux',
                    default => 'Unknown device',
                };
                $browser = match (true) {
                    str_contains($agent, 'Edg') => 'Edge',
                    str_contains($agent, 'OPR') => 'Opera',
                    str_contains($agent, 'Chrome') || str_contains($agent, 'CriOS') => 'Chrome',
                    str_contains($agent, 'Firefox') || str_contains($agent, 'FxiOS') => 'Firefox',
                    str_contains($agent, 'Safari') => 'Safari',
                    default => 'Unknown browser',
                };

                return [
                    'current' => $current, 'device' => $device, 'browser' => $browser,
                    'icon' => in_array($device, ['Android', 'iPhone', 'iPad'], true) ? 'mobile-screen' : 'laptop',
                    'ip' => $this->maskedIp($row->ip_address),
                    'last_activity' => CarbonImmutable::createFromTimestamp($row->last_activity, 'Africa/Nairobi'),
                    'handle' => $current ? null : $this->handle($row->id),
                ];
            })->values();
    }

    public function revoke(Request $request, string $handle): bool
    {
        if (! $this->available()) {
            return false;
        }

        $query = $this->active($request)->where('id', '!=', $request->session()->getId());
        $id = (clone $query)->pluck('id')->first(fn (string $id): bool => hash_equals($this->handle($id), $handle));
        if (! $id || ! $query->where('id', $id)->delete()) {
            return false;
        }

        $this->rotateRememberToken($request);

        return true;
    }

    public function revokeOthers(Request $request): void
    {
        $this->rotateRememberToken($request);
        if ($this->available()) {
            $this->rows($request)->where('id', '!=', $request->session()->getId())->delete();
        }
    }

    private function active(Request $request): Builder
    {
        return $this->rows($request)->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime'))->timestamp);
    }

    private function rows(Request $request): Builder
    {
        return DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', $request->user()->id);
    }

    private function rotateRememberToken(Request $request): void
    {
        $user = $request->user();
        $user->setRememberToken(Str::random(60));
        $user->save();
    }

    private function handle(string $id): string
    {
        return hash_hmac('sha256', 'institution-session:'.$id, (string) config('app.key'));
    }

    private function maskedIp(?string $ip): string
    {
        if (! $ip) {
            return '—';
        }
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return implode('.', array_slice(explode('.', $ip), 0, 2)).'.×.×';
        }
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $parts = unpack('nfirst/nsecond', inet_pton($ip));

            return sprintf('%x:%x:…', $parts['first'], $parts['second']);
        }

        return '—';
    }
}
