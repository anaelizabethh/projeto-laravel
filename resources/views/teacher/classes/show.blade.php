@extends('layouts.app')

@section('title', $schoolClass->name.' — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <div class="teacher-page-heading">
                <div><span class="eyebrow"><i class="bi bi-easel2" aria-hidden="true"></i> {{ $schoolClass->school_year }}</span><h1>{{ $schoolClass->name }}{{ $schoolClass->section ? ' · '.$schoolClass->section : '' }}</h1><p>Alunos e disciplinas associados a esta turma.</p></div>
                <a class="btn btn-soft" href="{{ route('teacher.classes.index') }}">Voltar às turmas</a>
            </div>
            <div class="row g-4">
                <div class="col-lg-5">
                    <section class="teacher-panel h-100">
                        <div class="teacher-panel-heading"><div><h2>Disciplinas</h2><p>Responsabilidades registradas para esta turma.</p></div></div>
                        <div class="teacher-list">
                            @forelse ($schoolClass->subjectAssignments as $assignment)
                                <div class="teacher-list-item">
                                    <span class="teacher-list-icon"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></span>
                                    <div><strong>{{ $assignment->subject->name }}</strong><small>{{ $assignment->teacher?->name ?? 'Professor não definido' }}</small></div>
                                </div>
                            @empty
                                <div class="teacher-empty-state">Nenhuma disciplina associada.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
                <div class="col-lg-7">
                    <section class="teacher-panel">
                        <div class="teacher-panel-heading"><div><h2>Alunos matriculados</h2><p>{{ $schoolClass->students->count() }} alunos nesta turma.</p></div></div>
                        <div class="table-responsive">
                            <table class="table teacher-table align-middle mb-0">
                                <thead><tr><th>Aluno</th><th>Matrícula</th><th>E-mail</th></tr></thead>
                                <tbody>
                                    @forelse ($schoolClass->students as $student)
                                        <tr><td><strong>{{ $student->name }}</strong></td><td>{{ $student->studentProfile?->registration_number ?? '—' }}</td><td>{{ $student->email }}</td></tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-secondary py-4">Nenhum aluno matriculado.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
@endsection
