<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkCompletionReport extends Model
{
    protected $fillable = [
        'project_id',
        'report_number',
        'report_date',
        'document_data',
    ];

    protected $casts = [
        'report_date' => 'date',
        'document_data' => 'array',
        'signed_pdf_uploaded_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}