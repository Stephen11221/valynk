<?php

namespace App\Models;

use Database\Factories\SchoolProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolProfile extends Model
{
    /** @use HasFactory<SchoolProfileFactory> */
    use HasFactory;

    public const LEVELS = [
        'early-years' => 'Early years',
        'primary' => 'Primary',
        'junior-secondary' => 'Junior secondary',
        'senior-secondary' => 'Senior secondary',
        'mixed' => 'Multiple levels',
    ];

    protected $fillable = ['name', 'county', 'level', 'contact_role'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function programmeRequests(): HasMany
    {
        return $this->hasMany(SchoolProgrammeRequest::class);
    }
}
