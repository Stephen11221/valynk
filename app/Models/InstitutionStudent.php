<?php

namespace App\Models;

use Database\Factories\InstitutionStudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InstitutionStudent extends Model
{
    /** @use HasFactory<InstitutionStudentFactory> */
    use HasFactory;

    public const STAGES = ['Understand', 'Direct', 'Strengthen', 'Develop', 'Thrive'];

    public const GENDERS = ['Male', 'Female', 'Other', 'Prefer not to say'];

    public const STATUSES = ['Active', 'Inactive'];

    protected $fillable = ['name', 'student_number', 'grade', 'stage', 'age', 'gender', 'enrolled_on', 'status'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(InstitutionReferral::class);
    }

    public function latestReferral(): HasOne
    {
        return $this->hasOne(InstitutionReferral::class)->ofMany(['referred_on' => 'max', 'id' => 'max']);
    }

    protected function casts(): array
    {
        return ['enrolled_on' => 'date', 'age' => 'integer'];
    }
}
