<?php

namespace App\Models;

use Database\Factories\InstitutionEngagementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionEngagement extends Model
{
    /** @use HasFactory<InstitutionEngagementFactory> */
    use HasFactory;

    public const ACTIVE_STATUSES = ['In Progress', 'Upcoming', 'Scheduled'];

    public const STATUSES = [...self::ACTIVE_STATUSES, 'Completed', 'On Hold', 'Cancelled'];

    public const HEALTH = ['On Track', 'At Risk', 'Needs Attention'];

    protected $fillable = [
        'institution_program_id', 'starts_on', 'next_session_on', 'status', 'health',
        'score', 'participation_rate', 'sessions_completed', 'sessions_planned',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(InstitutionProgram::class, 'institution_program_id');
    }

    public function reference(): string
    {
        return sprintf('ENG-%s-%03d', $this->created_at->format('Y'), $this->id);
    }

    protected function casts(): array
    {
        return [
            'starts_on' => 'date', 'next_session_on' => 'date',
            'score' => 'integer', 'participation_rate' => 'integer',
            'sessions_completed' => 'integer', 'sessions_planned' => 'integer',
        ];
    }
}
