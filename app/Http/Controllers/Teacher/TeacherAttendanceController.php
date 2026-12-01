<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherAttendanceController extends Controller
{
    public function index(): View
    {
        $teacherId = auth()->id();

        return view('teacher.attendance.index', [
            'records' => AttendanceRecord::whereHas('schoolClass.teachers', fn ($query) => $query->whereKey($teacherId))
                ->with(['schoolClass', 'student'])
                ->latest('attendance_date')
                ->paginate(25),
        ]);
    }

    public function create(Request $request): View
    {
        $filters = $request->validate([
            'school_class_id' => ['nullable', 'integer', 'exists:school_classes,id'],
            'attendance_date' => ['nullable', 'date', 'before_or_equal:today'],
        ], [
            'attendance_date.before_or_equal' => 'A frequência não pode ser registrada para uma data futura.',
        ]);

        $classes = $this->assignedClasses()->with('students.studentProfile')->get();
        $selectedClass = null;
        if (isset($filters['school_class_id'])) {
            $selectedClass = $classes->firstWhere('id', (int) $filters['school_class_id']);
            abort_if(! $selectedClass, 404);
        }

        $attendanceDate = $filters['attendance_date'] ?? today()->toDateString();
        $existingRecords = $selectedClass
            ? AttendanceRecord::where('school_class_id', $selectedClass->id)
                ->whereDate('attendance_date', $attendanceDate)
                ->get()
                ->keyBy('student_id')
            : collect();

        return view('teacher.attendance.create', compact(
            'classes',
            'selectedClass',
            'attendanceDate',
            'existingRecords'
        ));
    }

    public function store(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $attributes = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'attendance' => ['required', 'array'],
            'attendance.*' => ['required', 'in:0,1'],
        ], [
            'attendance_date.before_or_equal' => 'A frequência não pode ser registrada para uma data futura.',
            'attendance.required' => 'Marque a presença ou ausência de cada aluno.',
            'attendance.*.in' => 'Selecione presença ou ausência para cada aluno.',
        ]);

        $schoolClass = $this->assignedClasses()
            ->with('students')
            ->whereKey($attributes['school_class_id'])
            ->firstOrFail();
        $studentIds = $schoolClass->students->modelKeys();
        $submittedStudentIds = array_map('intval', array_keys($attributes['attendance']));
        sort($studentIds);
        sort($submittedStudentIds);

        if ($studentIds !== $submittedStudentIds) {
            throw ValidationException::withMessages([
                'attendance' => 'A lista precisa corresponder a todos os alunos matriculados na turma.',
            ]);
        }

        DB::transaction(function () use ($attributes, $schoolClass, $activity): void {
            foreach ($attributes['attendance'] as $studentId => $status) {
                $record = AttendanceRecord::where('school_class_id', $schoolClass->id)
                    ->where('student_id', $studentId)
                    ->whereDate('attendance_date', $attributes['attendance_date'])
                    ->first();
                if (! $record) {
                    $record = new AttendanceRecord([
                        'school_class_id' => $schoolClass->id,
                        'student_id' => $studentId,
                        'attendance_date' => $attributes['attendance_date'],
                    ]);
                }
                $record->is_present = $status === '1';

                if ($record->exists) {
                    $record->updated_by = auth()->id();
                } else {
                    $record->recorded_by = auth()->id();
                }

                $record->save();
            }

            $activity->record(
                auth()->user(),
                'Professor registrou frequência',
                $schoolClass->name.' — '.$attributes['attendance_date']
            );
        });

        return redirect()->route('teacher.attendance.index')
            ->with('status', 'Frequência salva para todos os alunos da turma.');
    }

    private function assignedClasses(): Builder
    {
        return SchoolClass::whereHas('teachers', fn ($query) => $query->whereKey(auth()->id()));
    }
}
