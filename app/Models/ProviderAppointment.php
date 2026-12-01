<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProviderAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_profile_id', 'development_connection_id', 'title', 'service', 'starts_at', 'ends_at', 'delivery_mode', 'venue', 'status',
    ];

    public function engagement(): BelongsTo
    {
        return $this->belongsTo(DevelopmentConnection::class, 'development_connection_id');
    }

    protected function casts(): array
    {
        return ['starts_at' => 'immutable_datetime', 'ends_at' => 'immutable_datetime'];
    }
}
