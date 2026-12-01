@extends('layouts.app')

@section('title', 'Histórico de avaliações — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <div class="teacher-page-heading">
                <div><span class="eyebrow"><i class="bi bi-card-checklist" aria-hidden="true"></i> Área do professor</span><h1>Histórico de avaliações</h1><p>Notas registradas nas disciplinas sob sua responsabilidade.</p></div>
                <a class="btn btn-primary" href="{{ route('teacher.grades.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Registrar nota</a>
            </div>
            <section class="teacher-panel">
                <div class="table-responsive">
                    <table class="table teacher-table align-middle mb-0">
                        <thead><tr><th>Aluno</th><th>Turma</th><th>Disciplina</th><th>Avaliação</th><th>Nota</th><th>Data</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($grades as $grade)
                                <tr>
                                    <td><strong>{{ $grade->student->name }}</strong></td>
                                    <td>{{ $grade->assignment->schoolClass->name }}{{ $grade->assignment->schoolClass->section ? ' · '.$grade->assignment->schoolClass->section : '' }}</td>
                                    <td>{{ $grade->assignment->subject->name }}</td>
                                    <td>{{ $grade->assessment }}</td>
                                    <td><span class="teacher-grade-value">{{ number_format((float) $grade->score, 2, ',', '.') }}</span></td>
                                    <td>{{ $grade->assessed_at->format('d/m/Y') }}</td>
                                    <td><a class="btn btn-soft btn-sm" href="{{ route('teacher.grades.edit', $grade) }}">Editar</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-secondary py-5">Ainda não há avaliações nas suas disciplinas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $grades->links() }}</div>
            </section>
        </div>
    </section>
@endsection
