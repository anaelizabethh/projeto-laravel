<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = [
        'name',
        'section',
        'school_year',
    ];

    protected function casts(): array
    {
        return [
            'school_year' => 'integer',
        ];
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'school_class_teacher', 'school_class_id', 'user_id')
            ->withTimestamps();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'school_class_student', 'school_class_id', 'user_id')
            ->withTimestamps();
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'school_class_subjects', 'school_class_id', 'subject_id')
            ->withPivot(['id', 'teacher_id'])
            ->withTimestamps();
    }

    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(SchoolClassSubject::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(ClassAnnouncement::class);
    }
}
