<?php

namespace App\Models;

use Database\Factories\InstitutionFolderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstitutionFolder extends Model
{
    /** @use HasFactory<InstitutionFolderFactory> */
    use HasFactory;

    protected $fillable = ['name'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(InstitutionDocument::class);
    }
}
