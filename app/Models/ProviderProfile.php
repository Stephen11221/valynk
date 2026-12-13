<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string|null $category
 * @property string|null $service
 */
class ProviderProfile extends Model
{
    public const VERIFICATION_STEPS = [
        'submitted' => 'Application Submitted',
        'documents' => 'Document Review',
        'call' => 'Verification Call',
        'review' => 'VALYNK Review',
        'approved' => 'Approved',
    ];

    public const REQUIRED_DOCUMENTS = ['identity', 'qualification'];

    protected $fillable = [
        'service', 'category', 'status', 'verification', 'business', 'services',
        'verification_steps', 'verification_feedback', 'is_published', 'service_active',
    ];

    protected $attributes = ['is_published' => true, 'service_active' => true];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<ProviderProfile>  $query
     * @return Builder<ProviderProfile>
     */
    #[Scope]
    protected function matchable(Builder $query): Builder
    {
        return $query->where('status', 'Approved')->where('verification', 'Verified')
            ->where('is_published', true)->where('service_active', true)->where('service', '!=', '')
            ->whereHas('user', fn (Builder $users) => $users->where('account_type', 'Provider')->where('is_admin', false));
    }

    public function isVerified(): bool
    {
        return $this->status === 'Approved' && $this->verification === 'Verified';
    }

    /** @return array{percent: int, missing: list<string>} */
    public function completion(User $user): array
    {
        $fields = [
            'Business name' => $this->business['name'] ?? null,
            'Business description' => $this->business['description'] ?? null,
            'Contact phone' => $user->phone,
            'Primary location' => $user->location,
            'Primary service' => $this->service,
            'Service category' => $this->category,
            'Experience summary' => $this->business['experience'] ?? null,
        ];
        $missing = array_keys(array_filter($fields, fn ($value): bool => blank($value)));

        return ['percent' => (int) round((count($fields) - count($missing)) / count($fields) * 100), 'missing' => $missing];
    }

    protected function casts(): array
    {
        return [
            'business' => 'array', 'services' => 'array', 'verification_steps' => 'array',
            'is_published' => 'boolean', 'service_active' => 'boolean',
        ];
    }
}
