@extends('layouts.admin')

@section('title', 'Detalhes da turma — EduConnect')
@section('page-title', 'Detalhes da turma')

@section('content')
    <div class="admin-section-heading">
        <div><h2>{{ $schoolClass->name }} {{ $schoolClass->section }}</h2><p>Ano letivo {{ $schoolClass->school_year }}</p></div>
        <a class="btn btn-primary" href="{{ route('admin.classes.edit', $schoolClass) }}"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar turma</a>
    </div>
    <div class="row g-3">
        <div class="col-lg-6">
            <section class="admin-panel h-100">
                <div class="admin-panel-heading"><div><h2>Professores</h2><p>Equipe associada à turma.</p></div></div>
                @forelse ($schoolClass->teachers as $teacher)
                    <div class="d-flex justify-content-between gap-2 py-2 border-bottom">
                        <a href="{{ route('admin.teachers.show', $teacher) }}">{{ $teacher->name }}</a>
                        <span class="text-secondary small">{{ $teacher->email }}</span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Nenhum professor associado.</p>
                @endforelse
            </section>
        </div>
        <div class="col-lg-6">
            <section class="admin-panel h-100">
                <div class="admin-panel-heading"><div><h2>Alunos</h2><p>Alunos matriculados nesta turma.</p></div></div>
                @forelse ($schoolClass->students as $student)
                    <div class="d-flex justify-content-between gap-2 py-2 border-bottom">
                        <a href="{{ route('admin.students.show', $student) }}">{{ $student->name }}</a>
                        <span class="text-secondary small">{{ $student->studentProfile?->registration_number ?? $student->email }}</span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Nenhum aluno matriculado.</p>
                @endforelse
            </section>
        </div>
        <div class="col-12">
            <section class="admin-panel">
                <div class="admin-panel-heading">
                    <div><h2>Disciplinas</h2><p>Disciplinas e professores responsáveis nesta turma.</p></div>
                    <a class="btn btn-sm btn-soft" href="{{ route('admin.subjects.index') }}">Gerenciar disciplinas</a>
                </div>
                @forelse ($schoolClass->subjectAssignments as $assignment)
                    <div class="d-flex flex-wrap justify-content-between gap-2 py-2 border-bottom">
                        <span>{{ $assignment->subject->name }}</span>
                        <span class="text-secondary">{{ $assignment->teacher?->name ?? 'Professor não definido' }}</span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Nenhuma disciplina associada.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
