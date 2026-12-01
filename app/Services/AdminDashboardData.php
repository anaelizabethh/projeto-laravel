<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\AttendanceRecord;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardData
{
    public function forYear(int $year): array
    {
        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end = $start->copy()->endOfYear();

        $grades = Grade::query()
            ->whereBetween('assessed_at', [$start->toDateString(), $end->toDateString()])
            ->whereHas('assignment.schoolClass', fn ($query) => $query->where('school_year', $year))
            ->get(['score', 'assessed_at']);

        $attendance = AttendanceRecord::query()
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->whereHas('schoolClass', fn ($query) => $query->where('school_year', $year))
            ->get(['is_present', 'attendance_date']);

        $scoresByMonth = array_fill(1, 12, []);
        foreach ($grades as $grade) {
            $scoresByMonth[$grade->assessed_at->month][] = (float) $grade->score;
        }

        $attendanceByMonth = array_fill(1, 12, ['present' => 0, 'total' => 0]);
        foreach ($attendance as $record) {
            $month = $record->attendance_date->month;
            $attendanceByMonth[$month]['total']++;
            $attendanceByMonth[$month]['present'] += (int) $record->is_present;
        }

        $monthlyPerformance = array_map(
            static fn (array $scores): ?float => $scores === [] ? null : round(array_sum($scores) / count($scores), 2),
            $scoresByMonth
        );
        $monthlyAttendance = array_map(
            static fn (array $records): ?float => $records['total'] === 0
                ? null
                : round(($records['present'] / $records['total']) * 100, 2),
            $attendanceByMonth
        );

        $attendanceCount = $attendance->count();

        return [
            'year' => $year,
            'schoolName' => SchoolSetting::query()->findOrFail(1)->school_name,
            'totalStudents' => User::where('role', UserRole::Student->value)->count(),
            'totalTeachers' => User::where('role', UserRole::Teacher->value)->count(),
            'totalClasses' => SchoolClass::where('school_year', $year)->count(),
            'totalSubjects' => Subject::count(),
            'averagePerformance' => $grades->isEmpty() ? null : round((float) $grades->avg('score'), 2),
            'attendanceRate' => $attendanceCount === 0
                ? null
                : round(($attendance->where('is_present', true)->count() / $attendanceCount) * 100, 2),
            'monthlyPerformance' => array_values($monthlyPerformance),
            'monthlyAttendance' => array_values($monthlyAttendance),
            'recentActivities' => ActivityLog::with('user')->latest('created_at')->limit(8)->get(),
            'hasPerformanceData' => $grades->isNotEmpty(),
            'hasAttendanceData' => $attendanceCount > 0,
        ];
    }
}
