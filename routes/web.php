<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SchoolEventController;
use App\Http\Controllers\Admin\SchoolSettingsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Teacher\TeacherAnnouncementController;
use App\Http\Controllers\Teacher\TeacherAttendanceController;
use App\Http\Controllers\Teacher\TeacherClassController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Teacher\TeacherGradeController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/cadastro', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/cadastro', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/senha/esqueci', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/senha/email', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/senha/redefinir/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/senha/redefinir', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:administrator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/painel', DashboardController::class)->name('dashboard');
    Route::resource('alunos', StudentController::class)->parameters(['alunos' => 'student'])->names('students');
    Route::resource('professores', TeacherController::class)->parameters(['professores' => 'teacher'])->names('teachers');
    Route::resource('turmas', SchoolClassController::class)->parameters(['turmas' => 'schoolClass'])->names('classes');
    Route::resource('disciplinas', SubjectController::class)->parameters(['disciplinas' => 'subject'])->names('subjects');
    Route::get('/disciplinas/{subject}/turmas', [SubjectController::class, 'editAssignments'])
        ->name('subjects.assignments.edit');
    Route::put('/disciplinas/{subject}/turmas', [SubjectController::class, 'updateAssignments'])
        ->name('subjects.assignments.update');
    Route::resource('notas', GradeController::class)->parameters(['notas' => 'grade'])->names('grades');
    Route::get('/frequencia', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/frequencia/registrar', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/frequencia', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/relatorios', [ReportController::class, 'index'])->name('reports.index');
    Route::resource('calendario', SchoolEventController::class)
        ->parameters(['calendario' => 'event'])
        ->names('calendar');
    Route::get('/configuracoes', [SchoolSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/configuracoes', [SchoolSettingsController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/professor/painel', TeacherDashboardController::class)->name('teacher.dashboard');
    Route::get('/professor/turmas', [TeacherClassController::class, 'index'])->name('teacher.classes.index');
    Route::get('/professor/turmas/{schoolClass}', [TeacherClassController::class, 'show'])->name('teacher.classes.show');
    Route::resource('/professor/notas', TeacherGradeController::class)
        ->parameters(['notas' => 'grade'])
        ->names('teacher.grades')
        ->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('/professor/frequencia', [TeacherAttendanceController::class, 'index'])->name('teacher.attendance.index');
    Route::get('/professor/frequencia/registrar', [TeacherAttendanceController::class, 'create'])->name('teacher.attendance.create');
    Route::post('/professor/frequencia', [TeacherAttendanceController::class, 'store'])->name('teacher.attendance.store');
    Route::resource('/professor/avisos', TeacherAnnouncementController::class)
        ->parameters(['avisos' => 'announcement'])
        ->names('teacher.announcements')
        ->except(['show']);
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/aluno/painel', StudentDashboardController::class)->name('student.dashboard');
});
