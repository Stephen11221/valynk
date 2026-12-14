<?php

namespace App\Models;

use Database\Factories\OrganisationProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganisationProfile extends Model
{
    /** @use HasFactory<OrganisationProfileFactory> */
    use HasFactory;

    public const TYPES = ['Employer', 'Foundation', 'NGO', 'Association', 'Public Body', 'Other'];

    protected $fillable = ['name', 'type', 'location', 'contact_email'];

    public function requests(): HasMany
    {
        return $this->hasMany(OrganisationRequest::class);
    }
}
