<?php

namespace App\Models;

use Database\Factories\MasterclassBookingFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class MasterclassBooking extends Model
{
    /** @use HasFactory<MasterclassBookingFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['user_id', 'plan', 'session_key', 'amount', 'standard_amount', 'credits', 'details'];

    protected $hidden = ['details', 'access_code', 'payment_reference'];

    protected function casts(): array
    {
        return [
            'details' => 'encrypted:array',
            'paid_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function beneficiaries(): Builder
    {
        return DB::table('masterclass_beneficiaries')->where('booking_id', $this->id);
    }

    public function accesses(): Builder
    {
        return DB::table('masterclass_accesses')->where('booking_id', $this->id);
    }

    public function isActive(): bool
    {
        return $this->status === 'paid' && $this->expires_at?->isFuture();
    }

    public function creditsForParticipant(): int
    {
        return $this->plan === 'group' ? $this->details['credits_per_beneficiary'] : $this->credits;
    }

    public function availableCredits(int $userId): int
    {
        return $this->isActive() ? $this->creditsForParticipant() - $this->accesses()->where('user_id', $userId)->count() : 0;
    }
}
