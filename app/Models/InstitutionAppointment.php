<?php

namespace App\Models;

use Database\Factories\InstitutionAppointmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionAppointment extends Model
{
    /** @use HasFactory<InstitutionAppointmentFactory> */
    use HasFactory;

    public const STATUSES = ['Upcoming', 'Completed', 'On Hold', 'Cancelled'];

    public const ATTENDANCE = ['Attended', 'No Show'];

    protected $fillable = ['institution_program_id', 'institution_student_id', 'title', 'provider', 'parent_name', 'starts_at', 'status', 'attendance'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(InstitutionProgram::class, 'institution_program_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(InstitutionStudent::class, 'institution_student_id');
    }

    protected function casts(): array
    {
        return ['starts_at' => 'immutable_datetime'];
    }
}
