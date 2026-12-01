<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProviderInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_profile_id', 'development_connection_id', 'reference', 'client', 'description', 'amount_cents', 'issued_on', 'due_on',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(ProviderPayment::class);
    }

    public function paidCents(): int
    {
        return (int) ($this->payments_sum_amount_cents ?? $this->payments->sum('amount_cents'));
    }

    public function balanceCents(): int
    {
        return max(0, $this->amount_cents - $this->paidCents());
    }

    public function paymentStatus(): string
    {
        return match (true) {
            $this->balanceCents() === 0 => 'Paid',
            $this->due_on->toDateString() < CarbonImmutable::today('Africa/Nairobi')->toDateString() => 'Overdue',
            $this->paidCents() > 0 => 'Partially paid',
            default => 'Pending',
        };
    }

    protected function casts(): array
    {
        return ['issued_on' => 'immutable_date', 'due_on' => 'immutable_date'];
    }
}
