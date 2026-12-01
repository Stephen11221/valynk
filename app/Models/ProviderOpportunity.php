<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProviderOpportunity extends Model
{
    use HasFactory;

    public const MODES = ['Online', 'In person', 'Hybrid'];

    protected $fillable = [
        'title', 'organisation', 'category', 'location', 'delivery_mode', 'age_group',
        'description', 'requirements', 'published_at', 'deadline_at',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(ProviderApplication::class);
    }

    #[Scope]
    protected function eligible(Builder $query, ProviderProfile $profile, ?string $location): Builder
    {
        return $query->where('category', $profile->category)
            ->whereNotNull('published_at')->where('published_at', '<=', now())
            ->where(fn (Builder $query) => $query->where('delivery_mode', 'Online')
                ->orWhereNull('location')
                ->when(filled($location), fn (Builder $query) => $query->orWhereRaw('LOWER(location) = ?', [mb_strtolower($location)])));
    }

    public function isOpen(): bool
    {
        return $this->published_at && $this->published_at->lte(now())
            && (! $this->deadline_at || $this->deadline_at->gt(now()));
    }

    protected function casts(): array
    {
        return ['published_at' => 'immutable_datetime', 'deadline_at' => 'immutable_datetime'];
    }
}
