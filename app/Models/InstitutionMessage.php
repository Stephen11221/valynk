<?php

namespace App\Models;

use Database\Factories\InstitutionMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionMessage extends Model
{
    /** @use HasFactory<InstitutionMessageFactory> */
    use HasFactory;

    protected $fillable = ['sender_id', 'body', 'attachment_path', 'attachment_name', 'attachment_size'];

    protected $hidden = ['attachment_path'];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(InstitutionConversation::class, 'institution_conversation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
