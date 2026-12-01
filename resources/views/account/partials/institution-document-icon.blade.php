<span class="institution-document-icon" data-file="{{ $document->extension }}" aria-hidden="true"><i class="fa-regular fa-{{ match($document->extension) {
    'pdf' => 'file-pdf', 'xlsx' => 'file-excel', 'docx' => 'file-word', 'pptx' => 'file-powerpoint', default => 'file-image',
} }}"></i></span>
