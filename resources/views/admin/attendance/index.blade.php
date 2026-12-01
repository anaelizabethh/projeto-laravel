@extends('layouts.admin')

@section('title', 'Frequência — EduConnect')
@section('page-title', 'Frequência')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Frequência</h2><p>Consulte os registros de presença e ausência.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.attendance.create') }}"><i class="bi bi-calendar-plus me-2" aria-hidden="true"></i>Registrar frequência</a>
    </div>
    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Data</th><th>Turma</th><th>Aluno</th><th>Situação</th></tr></thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $record->attendance_date->format('d/m/Y') }}</td>
                            <td>{{ $record->schoolClass->name }} {{ $record->schoolClass->section }}</td>
                            <td>{{ $record->student->name }}</td>
                            <td><span class="badge {{ $record->is_present ? 'text-bg-success' : 'text-bg-danger' }}">{{ $record->is_present ? 'Presente' : 'Ausente' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="admin-empty-state"><i class="bi bi-calendar2-check" aria-hidden="true"></i><p>Nenhum registro de frequência.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $records->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
