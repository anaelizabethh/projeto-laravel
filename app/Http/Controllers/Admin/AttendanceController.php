<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        return view('admin.attendance.index', [
            'records' => AttendanceRecord::with(['schoolClass', 'student'])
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

        $selectedClass = isset($filters['school_class_id'])
            ? SchoolClass::with(['students.studentProfile', 'subjects'])->findOrFail($filters['school_class_id'])
            : null;
        $attendanceDate = $filters['attendance_date'] ?? today()->toDateString();
        $existingRecords = $selectedClass
            ? AttendanceRecord::where('school_class_id', $selectedClass->id)
                ->whereDate('attendance_date', $attendanceDate)
                ->get()
                ->keyBy('student_id')
            : collect();

        return view('admin.attendance.create', [
            'classes' => SchoolClass::orderByDesc('school_year')->orderBy('name')->get(),
            'selectedClass' => $selectedClass,
            'attendanceDate' => $attendanceDate,
            'existingRecords' => $existingRecords,
        ]);
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'attendance' => ['required', 'array'],
            'attendance.*' => ['required', 'in:0,1'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'trimester' => ['nullable', 'integer', 'between:1,3'],
            'absence_type' => ['nullable', 'in:justificada,nao_justificada'],
        ], [
            'attendance_date.before_or_equal' => 'A frequência não pode ser registrada para uma data futura.',
            'attendance.required' => 'Marque a presença ou ausência de cada aluno.',
            'attendance.*.in' => 'Selecione presença ou ausência para cada aluno.',
        ]);

        $schoolClass = SchoolClass::with('students')->findOrFail($attributes['school_class_id']);
        $studentIds = $schoolClass->students->modelKeys();
        $submittedStudentIds = array_map('intval', array_keys($attributes['attendance']));
        sort($studentIds);
        sort($submittedStudentIds);

        if ($studentIds !== $submittedStudentIds) {
            throw ValidationException::withMessages([
                'attendance' => 'A lista de frequência precisa corresponder a todos os alunos matriculados na turma.',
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
                $record->subject_id = $attributes['subject_id'] ?? null;
                $record->trimester = $attributes['trimester'] ?? null;
                $record->absence_type = $status === '0'
                    ? ($attributes['absence_type'] ?? null)
                    : null;
                if ($record->exists) {
                    $record->updated_by = auth()->id();
                } else {
                    $record->recorded_by = auth()->id();
                }
                $record->save();
            }

            $activity->record(
                auth()->user(),
                'Frequência registrada',
                $schoolClass->name.' — '.$attributes['attendance_date']
            );
        });

        return redirect()->route('admin.attendance.index')
            ->with('status', 'Frequência salva para todos os alunos da turma.');
    }
}
