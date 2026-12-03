<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'category',
    ];

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'school_class_subjects', 'subject_id', 'school_class_id')
            ->withPivot(['id', 'teacher_id'])
            ->withTimestamps();
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(SchoolClassSubject::class);
    }
}
