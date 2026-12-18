<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DevelopmentConnection extends Model
{
    public const ENGAGEMENT_STATES = ['Accepted', 'Upcoming', 'Active', 'In Progress', 'On Hold', 'Completed', 'Cancelled'];

    public const SCHEDULABLE_STATES = ['Accepted', 'Upcoming', 'Active', 'In Progress'];

    protected $hidden = ['family_progress_notes', 'learning_enabled_at'];

    protected $fillable = [
        'user_id', 'provider_profile_id', 'development_child_id', 'status', 'match_evidence',
        'engagement_scope', 'engagement_started_at', 'engagement_completed_at', 'provider_saved_at', 'client_rating',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_profile_id');
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(DevelopmentChild::class, 'development_child_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(ProviderAppointment::class);
    }

    public function providerApplications(): HasMany
    {
        return $this->hasMany(ProviderApplication::class);
    }

    protected function casts(): array
    {
        return [
            'learning_enabled_at' => 'immutable_datetime',
            'family_progress_notes' => 'encrypted:array',
            'match_evidence' => 'array', 'engagement_started_at' => 'immutable_datetime',
            'engagement_completed_at' => 'immutable_datetime', 'provider_saved_at' => 'immutable_datetime',
        ];
    }
}
