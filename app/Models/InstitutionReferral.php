<?php

namespace App\Models;

use Database\Factories\InstitutionReferralFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionReferral extends Model
{
    /** @use HasFactory<InstitutionReferralFactory> */
    use HasFactory;

    public const STATUSES = ['Pending', 'Under Review', 'Matched', 'Declined'];

    public const STAGES = ['Discovery', 'Invitation Sent', 'Scheduled', 'In Progress', 'Completed', 'Declined'];

    public const ENGAGEMENT_STAGES = ['Scheduled', 'In Progress', 'Completed'];

    protected $fillable = ['institution_student_id', 'program', 'referred_on', 'status', 'stage', 'matched_with', 'matched_on', 'score'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(InstitutionStudent::class, 'institution_student_id');
    }

    protected function casts(): array
    {
        return ['referred_on' => 'date', 'matched_on' => 'date', 'score' => 'integer'];
    }
}
