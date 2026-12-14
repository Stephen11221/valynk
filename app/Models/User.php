<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'account_type', 'location', 'password'])]
#[Hidden(['password', 'remember_token', 'institution_notification_preferences', 'institution_organization', 'institution_theme'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function providerProfile(): HasOne
    {
        return $this->hasOne(ProviderProfile::class);
    }

    public function schoolProfile(): HasOne
    {
        return $this->hasOne(SchoolProfile::class);
    }

    public function organisationProfile(): HasOne
    {
        return $this->hasOne(OrganisationProfile::class);
    }

    public function institutionDocuments(): HasMany
    {
        return $this->hasMany(InstitutionDocument::class);
    }

    public function institutionFolders(): HasMany
    {
        return $this->hasMany(InstitutionFolder::class);
    }

    public function institutionAppointments(): HasMany
    {
        return $this->hasMany(InstitutionAppointment::class);
    }

    public function institutionPrograms(): HasMany
    {
        return $this->hasMany(InstitutionProgram::class);
    }

    public function institutionStudents(): HasMany
    {
        return $this->hasMany(InstitutionStudent::class);
    }

    public function institutionReferrals(): HasManyThrough
    {
        return $this->hasManyThrough(InstitutionReferral::class, InstitutionStudent::class);
    }

    public function supportMessages(): HasMany
    {
        return $this->hasMany(SupportMessage::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'institution_notification_preferences' => 'array',
            'institution_organization' => 'array',
        ];
    }
}
