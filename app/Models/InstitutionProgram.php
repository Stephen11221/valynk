<?php

namespace App\Models;

use Database\Factories\InstitutionProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class InstitutionProgram extends Model
{
    /** @use HasFactory<InstitutionProgramFactory> */
    use HasFactory;

    public const STATUSES = ['Active', 'Upcoming', 'In Progress', 'Scheduled', 'Completed', 'Draft', 'Archived'];

    protected $fillable = ['name', 'format', 'category', 'provider', 'stage', 'starts_on', 'ends_on', 'status'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(InstitutionStudent::class, 'institution_program_student');
    }

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }
}
