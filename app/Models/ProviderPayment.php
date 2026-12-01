<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProviderPayment extends Model
{
    use HasFactory;

    protected $fillable = ['provider_invoice_id', 'reference', 'amount_cents', 'method', 'received_at'];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(ProviderInvoice::class, 'provider_invoice_id');
    }

    protected function casts(): array
    {
        return ['received_at' => 'immutable_datetime'];
    }
}
