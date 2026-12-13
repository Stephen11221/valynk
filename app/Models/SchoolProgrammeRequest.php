<?php

namespace App\Models;

use Database\Factories\SchoolProgrammeRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolProgrammeRequest extends Model
{
    /** @use HasFactory<SchoolProgrammeRequestFactory> */
    use HasFactory;

    public const STATUSES = [
        'submitted' => 'Awaiting review',
        'reviewed' => 'Reviewed',
        'withdrawn' => 'Withdrawn',
    ];

    protected $attributes = ['status' => 'submitted'];

    protected $fillable = ['submission_key', 'pathway', 'title', 'details', 'group_size', 'preferred_date'];

    public function schoolProfile(): BelongsTo
    {
        return $this->belongsTo(SchoolProfile::class);
    }

    protected function casts(): array
    {
        return [
            'group_size' => 'integer',
            'preferred_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }
}
