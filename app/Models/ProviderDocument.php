<?php

namespace App\Models;

use Database\Factories\ProviderDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProviderDocument extends Model
{
    /** @use HasFactory<ProviderDocumentFactory> */
    use HasFactory;

    public const TYPES = [
        'business-registration' => 'Business registration',
        'identity' => 'ID or passport',
        'tax-compliance' => 'Tax compliance',
        'good-conduct' => 'Good conduct',
        'qualification' => 'Professional qualification',
        'insurance' => 'Insurance cover',
        'certificate' => 'VALYNK certificate',
        'other' => 'Other',
    ];

    protected $fillable = [
        'user_id', 'type', 'name', 'path', 'review_status', 'review_feedback', 'reviewed_at',
        'expires_on', 'superseded_at', 'supersedes_id',
    ];

    protected $hidden = ['path'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return ['expires_on' => 'immutable_date', 'reviewed_at' => 'immutable_datetime', 'superseded_at' => 'immutable_datetime'];
    }
}
