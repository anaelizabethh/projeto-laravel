@extends('layouts.admin')

@section('title', 'Detalhes da nota — EduConnect')
@section('page-title', 'Detalhes da avaliação')

@section('content')
    <div class="admin-section-heading">
        <div><h2>{{ $grade->assessment }}</h2><p>{{ $grade->student->name }} · {{ $grade->assessed_at->format('d/m/Y') }}</p></div>
        <a class="btn btn-primary" href="{{ route('admin.grades.edit', $grade) }}"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar</a>
    </div>
    <section class="admin-panel">
        <div class="row g-4">
            <div class="col-md-6"><span class="text-secondary small d-block">Turma</span><strong>{{ $grade->assignment->schoolClass->name }} {{ $grade->assignment->schoolClass->section }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Disciplina</span><strong>{{ $grade->assignment->subject->name }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Professor responsável</span><strong>{{ $grade->assignment->teacher?->name ?? 'Não definido' }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Nota</span><strong>{{ number_format((float) $grade->score, 2, ',', '.') }} / 10</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Registrada por</span><strong>{{ $grade->recorder?->name ?? 'Conta removida' }}</strong></div>
        </div>
    </section>
@endsection
