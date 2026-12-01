<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Services\AdminDashboardData;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(AdminDashboardData $dashboardData): View
    {
        $year = SchoolSetting::query()->findOrFail(1)->academic_year;
        $summary = $dashboardData->forYear($year);
        $grades = Grade::with(['assignment.subject', 'assignment.schoolClass'])
            ->whereHas('assignment.schoolClass', fn ($query) => $query->where('school_year', $year))
            ->whereYear('assessed_at', $year)
            ->get();
        $attendance = AttendanceRecord::with('schoolClass')
            ->whereHas('schoolClass', fn ($query) => $query->where('school_year', $year))
            ->whereYear('attendance_date', $year)
            ->get();

        return view('admin.reports.index', [
            'summary' => $summary,
            'classes' => SchoolClass::where('school_year', $year)
                ->withCount(['students', 'teachers', 'subjects'])
                ->orderBy('name')
                ->get(),
            'subjectPerformance' => $grades
                ->groupBy(fn (Grade $grade): int => $grade->assignment->subject_id)
                ->map(fn ($records) => [
                    'subject' => $records->first()->assignment->subject->name,
                    'average' => round((float) $records->avg('score'), 2),
                    'assessments' => $records->count(),
                ])
                ->values(),
            'classAttendance' => $attendance
                ->groupBy(fn (AttendanceRecord $record): int => $record->school_class_id)
                ->map(fn ($records) => [
                    'class' => $records->first()->schoolClass->name,
                    'present' => $records->where('is_present', true)->count(),
                    'total' => $records->count(),
                    'rate' => round(($records->where('is_present', true)->count() / $records->count()) * 100, 2),
                ])
                ->values(),
        ]);
    }
}
