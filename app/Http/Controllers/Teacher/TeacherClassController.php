<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\View\View;

class TeacherClassController extends Controller
{
    public function index(): View
    {
        $classes = SchoolClass::whereHas('teachers', fn ($query) => $query->whereKey(auth()->id()))
            ->withCount('students')
            ->with('subjectAssignments.subject')
            ->orderByDesc('school_year')
            ->orderBy('name')
            ->get();

        return view('teacher.classes.index', compact('classes'));
    }

    public function show(SchoolClass $schoolClass): View
    {
        abort_unless(
            $schoolClass->teachers()->whereKey(auth()->id())->exists(),
            404
        );

        $schoolClass->load([
            'students.studentProfile',
            'subjectAssignments.subject',
            'subjectAssignments.teacher',
        ]);

        return view('teacher.classes.show', compact('schoolClass'));
    }
}
