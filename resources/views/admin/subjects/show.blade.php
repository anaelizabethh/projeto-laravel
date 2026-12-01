@extends('layouts.admin')

@section('title', 'Disciplina — EduConnect')
@section('page-title', 'Detalhes da disciplina')

@section('content')
    <div class="admin-section-heading">
        <div><h2>{{ $subject->name }}</h2><p>Código <span class="admin-role-pill">{{ $subject->code }}</span></p></div>
        <div class="admin-action-group">
            <a class="btn btn-soft" href="{{ route('admin.subjects.assignments.edit', $subject) }}">Associar turmas</a>
            <a class="btn btn-primary" href="{{ route('admin.subjects.edit', $subject) }}">Editar disciplina</a>
        </div>
    </div>
    @if ($subject->description)
        <section class="admin-panel mb-4"><p class="mb-0">{{ $subject->description }}</p></section>
    @endif
    <section class="admin-panel">
        <div class="admin-panel-heading"><div><h2>Turmas e professores responsáveis</h2><p>Associações desta disciplina.</p></div></div>
        @forelse ($subject->assignments as $assignment)
            <div class="d-flex flex-wrap justify-content-between gap-2 py-2 border-bottom">
                <a href="{{ route('admin.classes.show', $assignment->schoolClass) }}">
                    {{ $assignment->schoolClass->name }} {{ $assignment->schoolClass->section }} · {{ $assignment->schoolClass->school_year }}
                </a>
                <span class="text-secondary">{{ $assignment->teacher?->name ?? 'Professor não definido' }}</span>
            </div>
        @empty
            <p class="text-secondary mb-0">Esta disciplina ainda não foi associada a uma turma.</p>
        @endforelse
    </section>
@endsection
