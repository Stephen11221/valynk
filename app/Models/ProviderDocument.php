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
        'other' => 'Other',
    ];

    protected $fillable = ['user_id', 'type', 'name', 'path'];

    protected $hidden = ['path'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
