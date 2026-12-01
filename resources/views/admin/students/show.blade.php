@extends('layouts.admin')

@section('title', 'Perfil do aluno — EduConnect')
@section('page-title', 'Perfil do aluno')

@section('content')
    <div class="admin-section-heading">
        <div><h2>{{ $student->name }}</h2><p>Perfil e vínculos acadêmicos do aluno.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.students.edit', $student) }}"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar</a>
    </div>
    <section class="admin-panel mb-4">
        <div class="row g-4">
            <div class="col-md-6"><span class="text-secondary small d-block">E-mail</span><strong>{{ $student->email }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Matrícula</span><strong>{{ $student->studentProfile?->registration_number ?? 'Pendente' }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Telefone</span><strong>{{ $student->studentProfile?->phone ?? '—' }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Nascimento</span><strong>{{ $student->studentProfile?->date_of_birth?->format('d/m/Y') ?? '—' }}</strong></div>
            <div class="col-12"><span class="text-secondary small d-block">Endereço</span><strong>{{ $student->studentProfile?->address ?? '—' }}</strong></div>
        </div>
    </section>
    <section class="admin-panel">
        <div class="admin-panel-heading"><div><h2>Turmas matriculadas</h2><p>Turmas às quais o aluno está associado.</p></div></div>
        @forelse ($student->schoolClasses as $schoolClass)
            <div class="d-flex flex-wrap justify-content-between gap-2 py-2 border-bottom">
                <a href="{{ route('admin.classes.show', $schoolClass) }}">{{ $schoolClass->name }} {{ $schoolClass->section }}</a>
                <span class="text-secondary">{{ $schoolClass->school_year }}</span>
            </div>
        @empty
            <p class="text-secondary mb-0">O aluno ainda não está associado a uma turma.</p>
        @endforelse
    </section>
@endsection
