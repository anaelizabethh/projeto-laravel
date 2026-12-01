@extends('layouts.app')

@section('title', 'Minhas turmas — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <div class="teacher-page-heading">
                <div><span class="eyebrow"><i class="bi bi-easel2" aria-hidden="true"></i> Área do professor</span><h1>Minhas turmas</h1><p>Consulte as turmas às quais você está associado.</p></div>
            </div>
            <div class="row g-3">
                @forelse ($classes as $schoolClass)
                    <div class="col-md-6 col-xl-4">
                        <a class="teacher-class-card h-100" href="{{ route('teacher.classes.show', $schoolClass) }}">
                            <span class="teacher-class-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                            <strong>{{ $schoolClass->name }}{{ $schoolClass->section ? ' · '.$schoolClass->section : '' }}</strong>
                            <span>{{ $schoolClass->school_year }} · {{ $schoolClass->students_count }} alunos</span>
                            <span>{{ $schoolClass->subjectAssignments->pluck('subject.name')->filter()->unique()->join(', ') ?: 'Sem disciplinas atribuídas' }}</span>
                        </a>
                    </div>
                @empty
                    <div class="col-12"><div class="teacher-empty-state">Você ainda não está associado a nenhuma turma.</div></div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
