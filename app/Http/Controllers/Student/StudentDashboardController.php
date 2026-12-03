<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\ClassAnnouncement;
use App\Models\Grade;
use App\Models\SchoolClassSubject;
use App\Models\SchoolEvent;
use App\Models\SchoolSetting;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function __invoke(): View
    {
        $student = auth()->user();
        $academicYear = SchoolSetting::query()->findOrFail(1)->academic_year;
        $yearStart = "{$academicYear}-01-01";
        $yearEnd = "{$academicYear}-12-31";
        $classes = $student->schoolClasses()
            ->where('school_year', $academicYear)
            ->with('teachers')
            ->orderBy('name')
            ->get();
        $classIds = $classes->modelKeys();
        $assignments = SchoolClassSubject::whereIn('school_class_id', $classIds)
            ->with(['subject', 'schoolClass'])
            ->orderBy('school_class_id')
            ->get();
        $grades = Grade::where('student_id', $student->id)
            ->whereIn('school_class_subject_id', $assignments->modelKeys())
            ->whereBetween('assessed_at', [$yearStart, $yearEnd])
            ->with(['assignment.subject', 'assignment.schoolClass'])
            ->orderBy('assessed_at')
            ->orderBy('id')
            ->get();

        $subjects = $assignments->groupBy('subject_id')
            ->map(function ($subjectAssignments) use ($grades): array {
                $subjectGrades = $grades
                    ->whereIn('school_class_subject_id', $subjectAssignments->modelKeys())
                    ->values();

                return [
                    'subject' => $subjectAssignments->first()->subject,
                    'classes' => $subjectAssignments->pluck('schoolClass')->unique('id')->values(),
                    'grades' => $subjectGrades,
                    'average' => $subjectGrades->isEmpty()
                        ? null
                        : round((float) $subjectGrades->avg(fn (Grade $grade): float => (float) $grade->score), 2),
                ];
            })
            ->sortBy(fn (array $row): string => $row['subject']->name)
            ->values();

        $reportSections = $subjects
            ->groupBy(fn (array $row): string => $row['subject']->category)
            ->map(function ($rows, string $category): array {
                $reportRows = $rows->map(function (array $row): array {
                    $trimesterGrades = collect([1, 2, 3])->mapWithKeys(function (int $trimester) use ($row): array {
                        $grade = $row['grades']->first(function (Grade $item) use ($trimester): bool {
                            $itemTrimester = $item->trimester
                                ?? ($item->assessed_at->month <= 4 ? 1 : ($item->assessed_at->month <= 8 ? 2 : 3));

                            return $itemTrimester === $trimester;
                        });

                        return [$trimester => $grade];
                    });

                    $availableGrades = $trimesterGrades->filter();
                    $complete = $availableGrades->count() === 3;
                    $annualAverage = $availableGrades->isEmpty()
                        ? null
                        : round((float) $row['grades']->avg(fn (Grade $grade): float => (float) $grade->score), 2);

                    $situation = $availableGrades->isEmpty()
                        ? 'Pendente'
                        : (! $complete
                            ? 'Em andamento'
                            : ($annualAverage >= 7 ? 'Aprovado' : 'Recuperação'));

                    return [
                        'subject' => $row['subject'],
                        'trimesters' => $trimesterGrades,
                        'annualAverage' => $annualAverage,
                        'final' => $complete ? $annualAverage : null,
                        'situation' => $situation,
                    ];
                })->sortBy(fn (array $row): string => $row['subject']->name)->values();

                return [
                    'title' => $category === 'itinerarios_formativos'
                        ? 'UNIDADES CURRICULARES — ITINERÁRIOS FORMATIVOS'
                        : 'FORMAÇÃO GERAL BÁSICA',
                    'rows' => $reportRows,
                ];
            })
            ->sortBy(fn (array $section, string $category): int => $category === 'formacao_geral_basica' ? 0 : 1)
            ->values();

        $attendance = AttendanceRecord::where('student_id', $student->id)
            ->whereIn('school_class_id', $classIds)
            ->whereBetween('attendance_date', [$yearStart, $yearEnd])
            ->get(['is_present']);
        $attendanceCount = $attendance->count();
        $absenceCount = $attendance->where('is_present', false)->count();
        $absenceIndex = $attendanceCount === 0
            ? null
            : round(($absenceCount / $attendanceCount) * 100, 1);

        $profile = $student->studentProfile;
        $frequencyPercentage = $profile?->attendance_frequency !== null
            ? (float) $profile->attendance_frequency
            : ($absenceIndex === null ? null : round(100 - $absenceIndex, 1));
        $absencePercentage = $profile?->absence_percentage !== null
            ? (float) $profile->absence_percentage
            : $absenceIndex;

        $registeredGrades = Grade::where('student_id', $student->id)
            ->whereIn('school_class_subject_id', $assignments->modelKeys())
            ->whereBetween('assessed_at', [$yearStart, $yearEnd])
            ->get();
        $generalAverage = $registeredGrades->isEmpty()
            ? null
            : round((float) $registeredGrades->avg(fn (Grade $grade): float => (float) $grade->score), 1);

        $absenceDetails = AttendanceRecord::where('student_id', $student->id)
            ->where('is_present', false)
            ->whereIn('school_class_id', $classIds)
            ->whereBetween('attendance_date', [$yearStart, $yearEnd])
            ->with('subject')
            ->orderBy('trimester')
            ->orderBy('subject_id')
            ->get();

        $subjectsWithGrades = $subjects->whereNotNull('average');
        $fallbackGeneralAverage = $subjectsWithGrades->isEmpty()
            ? null
            : round((float) $subjectsWithGrades->avg('average'), 1);
        if ($generalAverage === null) {
            $generalAverage = $fallbackGeneralAverage;
        }

        return view('dashboards.student', [
            'student' => $student->loadMissing('studentProfile'),
            'academicYear' => $academicYear,
            'classes' => $classes,
            'subjects' => $subjects,
            'reportSections' => $reportSections,
            'generalAverage' => $generalAverage,
            'absenceCount' => $absenceCount,
            'attendanceCount' => $attendanceCount,
            'absenceIndex' => $absenceIndex,
            'frequencyPercentage' => $frequencyPercentage,
            'absencePercentage' => $absencePercentage,
            'absenceDetails' => $absenceDetails,
            'announcements' => ClassAnnouncement::whereIn('school_class_id', $classIds)
                ->where('published_at', '<=', now())
                ->with(['schoolClass', 'publisher'])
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
