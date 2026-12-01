<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProviderApplication extends Model
{
    use HasFactory;

    public const TRANSITIONS = [
        'Submitted' => ['In Review', 'Shortlisted', 'Accepted', 'Declined'],
        'In Review' => ['Shortlisted', 'Accepted', 'Declined'],
        'Shortlisted' => ['Accepted', 'Declined'],
    ];

    protected $fillable = ['provider_opportunity_id', 'provider_profile_id', 'statement', 'status', 'development_connection_id'];

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(ProviderOpportunity::class, 'provider_opportunity_id');
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_profile_id');
    }

    public function connection(): BelongsTo
    {
        return $this->belongsTo(DevelopmentConnection::class, 'development_connection_id');
    }
}
