<?php

namespace App\Models;

use Database\Factories\OrganisationRequestFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganisationRequest extends Model
{
    /** @use HasFactory<OrganisationRequestFactory> */
    use HasFactory, HasUuids;

    public const STATUSES = ['draft' => 'Draft', 'submitted' => 'Awaiting review', 'reviewed' => 'Reviewed'];

    protected $attributes = ['status' => 'draft'];

    protected $fillable = ['module', 'title', 'description', 'quantity'];

    public function organisationProfile(): BelongsTo
    {
        return $this->belongsTo(OrganisationProfile::class);
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'reviewed_at' => 'datetime',
            'response_read_at' => 'datetime',
        ];
    }
}
