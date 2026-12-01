<?php

namespace App\Models;

use Database\Factories\InstitutionDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionDocument extends Model
{
    /** @use HasFactory<InstitutionDocumentFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'programs' => 'Programs', 'reports' => 'Reports', 'invoices' => 'Invoices',
        'assessments' => 'Assessments', 'marketing' => 'Marketing', 'contracts' => 'Contracts',
        'media' => 'Media', 'other' => 'Other',
    ];

    public const EXTENSIONS = ['pdf', 'docx', 'xlsx', 'pptx', 'jpg', 'jpeg', 'png', 'webp'];

    protected $fillable = ['institution_folder_id', 'institution_program_id', 'name', 'category', 'path', 'extension', 'size'];

    protected $hidden = ['path'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(InstitutionFolder::class, 'institution_folder_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(InstitutionProgram::class, 'institution_program_id');
    }

    protected function casts(): array
    {
        return ['size' => 'integer', 'download_count' => 'integer', 'shared_at' => 'datetime'];
    }
}
