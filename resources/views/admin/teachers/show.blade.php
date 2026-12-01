@extends('layouts.admin')

@section('title', 'Perfil do professor — EduConnect')
@section('page-title', 'Perfil do professor')

@section('content')
    <div class="admin-section-heading">
        <div class="d-flex align-items-center gap-3">
            @if ($teacher->profile_photo_path)
                <img class="teacher-avatar" src="{{ Storage::disk('public')->url($teacher->profile_photo_path) }}" alt="Foto de {{ $teacher->name }}">
            @endif
            <div><h2>{{ $teacher->name }}</h2><p>{{ $teacher->email }}</p></div>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.teachers.edit', $teacher) }}"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar</a>
    </div>
    <section class="admin-panel">
        <div class="admin-panel-heading"><div><h2>Turmas atribuídas</h2><p>O professor pode ser associado a disciplinas na edição de cada disciplina.</p></div></div>
        @forelse ($teacher->teachingClasses as $schoolClass)
            <div class="d-flex flex-wrap justify-content-between gap-2 py-2 border-bottom">
                <a href="{{ route('admin.classes.show', $schoolClass) }}">{{ $schoolClass->name }} {{ $schoolClass->section }}</a>
                <span class="text-secondary">{{ $schoolClass->school_year }}</span>
            </div>
        @empty
            <p class="text-secondary mb-0">O professor ainda não está associado a uma turma.</p>
        @endforelse
    </section>
@endsection
