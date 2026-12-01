@extends('layouts.app')

@section('title', 'Frequência — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <div class="teacher-page-heading">
                <div><span class="eyebrow"><i class="bi bi-calendar2-check" aria-hidden="true"></i> Área do professor</span><h1>Frequência</h1><p>Histórico das turmas às quais você está associado.</p></div>
                <a class="btn btn-primary" href="{{ route('teacher.attendance.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Registrar frequência</a>
            </div>
            <section class="teacher-panel">
                <div class="table-responsive">
                    <table class="table teacher-table align-middle mb-0">
                        <thead><tr><th>Data</th><th>Turma</th><th>Aluno</th><th>Situação</th></tr></thead>
                        <tbody>
                            @forelse ($records as $record)
                                <tr>
                                    <td>{{ $record->attendance_date->format('d/m/Y') }}</td>
                                    <td>{{ $record->schoolClass->name }}{{ $record->schoolClass->section ? ' · '.$record->schoolClass->section : '' }}</td>
                                    <td><strong>{{ $record->student->name }}</strong></td>
                                    <td><span class="badge {{ $record->is_present ? 'text-bg-success' : 'text-bg-danger' }}">{{ $record->is_present ? 'Presente' : 'Ausente' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-5">Nenhum registro de frequência nas suas turmas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $records->links() }}</div>
            </section>
        </div>
    </section>
@endsection
