<?php

namespace App\Models;

use Database\Factories\InstitutionConversationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InstitutionConversation extends Model
{
    /** @use HasFactory<InstitutionConversationFactory> */
    use HasFactory;

    protected $fillable = ['institution_id', 'recipient_id', 'institution_program_id', 'is_important', 'is_muted', 'is_archived', 'recipient_archived_at'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'institution_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(InstitutionProgram::class, 'institution_program_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(InstitutionMessage::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(InstitutionMessage::class)->latestOfMany();
    }

    protected function casts(): array
    {
        return ['is_important' => 'boolean', 'is_muted' => 'boolean', 'is_archived' => 'boolean', 'recipient_archived_at' => 'immutable_datetime'];
    }
}
