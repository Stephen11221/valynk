<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string|null $solution
 */
class DevelopmentChild extends Model
{
    protected $fillable = ['user_id', 'name', 'age', 'grade', 'school', 'solution', 'pwd_status', 'pwd_details', 'support_notes'];

    protected $hidden = ['learning_profile', 'pwd_status', 'pwd_details', 'support_notes'];

    protected function casts(): array
    {
        return ['learning_profile' => 'encrypted:array', 'pwd_status' => 'encrypted', 'pwd_details' => 'encrypted', 'support_notes' => 'encrypted'];
    }

    /** @return HasMany<DevelopmentAssessment, $this> */
    public function assessments(): HasMany
    {
        return $this->hasMany(DevelopmentAssessment::class);
    }
}
