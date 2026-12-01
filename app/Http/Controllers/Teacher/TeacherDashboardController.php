<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassAnnouncement;
use App\Models\SchoolClass;
use App\Models\SchoolClassSubject;
use App\Models\SchoolEvent;
use App\Models\SchoolSetting;
use Illuminate\View\View;

class TeacherDashboardController extends Controller
{
    public function __invoke(): View
    {
        $teacher = auth()->user();
        $academicYear = SchoolSetting::query()->findOrFail(1)->academic_year;
        $classes = SchoolClass::whereHas('teachers', fn ($query) => $query->whereKey($teacher->id))
            ->where('school_year', $academicYear)
            ->with(['students', 'subjectAssignments.subject'])
            ->orderBy('name')
            ->get();
        $assignments = SchoolClassSubject::where('teacher_id', $teacher->id)
            ->whereHas('schoolClass.teachers', fn ($query) => $query->whereKey($teacher->id))
            ->with(['schoolClass', 'subject'])
            ->orderBy('school_class_id')
            ->get();
        $classIds = $classes->modelKeys();
        $studentCount = $classes->flatMap->students->unique('id')->count();

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'classes' => $classes,
            'assignments' => $assignments,
            'academicYear' => $academicYear,
            'studentCount' => $studentCount,
            'announcements' => ClassAnnouncement::whereIn('school_class_id', $classIds)
                ->where('published_at', '<=', now())
                ->with('schoolClass')
                ->latest('published_at')
                ->limit(5)
                ->get(),
            'events' => SchoolEvent::where('is_published', true)
                ->where(function ($query) {
                    $query->where('starts_at', '>=', now())
                        ->orWhere(function ($ongoing) {
                            $ongoing->where('starts_at', '<=', now())
                                ->where('ends_at', '>=', now());
                        });
                })
                ->orderBy('starts_at')
                ->limit(8)
                ->get(),
        ]);
    }
}
