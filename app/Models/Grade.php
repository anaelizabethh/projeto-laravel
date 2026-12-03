<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'school_class_subject_id',
        'student_id',
        'recorded_by',
        'updated_by',
        'assessment',
        'trimester',
        'score',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'trimester' => 'integer',
            'assessed_at' => 'date',
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(SchoolClassSubject::class, 'school_class_subject_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
