@extends('layouts.admin')

@section('title', 'Relatórios — EduConnect')
@section('page-title', 'Relatórios')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Relatórios escolares</h2><p>Dados consolidados do ano letivo {{ $summary['year'] }}.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.settings.edit') }}"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Alterar ano letivo</a>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><article class="admin-stat-card"><span class="admin-stat-label">Alunos</span><strong class="admin-stat-value">{{ $summary['totalStudents'] }}</strong><span class="admin-stat-note">Contas cadastradas</span></article></div>
        <div class="col-sm-6 col-xl-3"><article class="admin-stat-card"><span class="admin-stat-label">Professores</span><strong class="admin-stat-value">{{ $summary['totalTeachers'] }}</strong><span class="admin-stat-note">Contas cadastradas</span></article></div>
        <div class="col-sm-6 col-xl-3"><article class="admin-stat-card"><span class="admin-stat-label">Média de avaliações</span><strong class="admin-stat-value">{{ $summary['averagePerformance'] === null ? '—' : number_format($summary['averagePerformance'], 2, ',', '.') }}</strong><span class="admin-stat-note">Escala de 0 a 10</span></article></div>
        <div class="col-sm-6 col-xl-3"><article class="admin-stat-card"><span class="admin-stat-label">Frequência geral</span><strong class="admin-stat-value">{{ $summary['attendanceRate'] === null ? '—' : number_format($summary['attendanceRate'], 1, ',', '.').'%' }}</strong><span class="admin-stat-note">Presenças registradas</span></article></div>
    </div>
    <div class="row g-3">
        <div class="col-xl-6">
            <section class="admin-panel h-100">
                <div class="admin-panel-heading"><div><h2>Desempenho por disciplina</h2><p>Média das avaliações lançadas no ano.</p></div></div>
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead><tr><th>Disciplina</th><th>Média</th><th>Avaliações</th></tr></thead>
                        <tbody>
                            @forelse ($subjectPerformance as $row)
                                <tr><td>{{ $row['subject'] }}</td><td>{{ number_format($row['average'], 2, ',', '.') }}</td><td>{{ $row['assessments'] }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-secondary py-4">Nenhuma avaliação lançada neste ano letivo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        <div class="col-xl-6">
            <section class="admin-panel h-100">
                <div class="admin-panel-heading"><div><h2>Frequência por turma</h2><p>Presenças sobre o total de registros.</p></div></div>
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead><tr><th>Turma</th><th>Presenças</th><th>Registros</th><th>Frequência</th></tr></thead>
                        <tbody>
                            @forelse ($classAttendance as $row)
                                <tr><td>{{ $row['class'] }}</td><td>{{ $row['present'] }}</td><td>{{ $row['total'] }}</td><td>{{ number_format($row['rate'], 1, ',', '.') }}%</td></tr>
                            @empty
                                <tr><td colspan="4" class="text-secondary py-4">Nenhuma frequência registrada neste ano letivo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
        <div class="col-12">
            <section class="admin-panel">
                <div class="admin-panel-heading"><div><h2>Turmas</h2><p>Alunos, professores e disciplinas associadas.</p></div></div>
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead><tr><th>Turma</th><th>Alunos</th><th>Professores</th><th>Disciplinas</th></tr></thead>
                        <tbody>
                            @forelse ($classes as $schoolClass)
                                <tr><td>{{ $schoolClass->name }} {{ $schoolClass->section }}</td><td>{{ $schoolClass->students_count }}</td><td>{{ $schoolClass->teachers_count }}</td><td>{{ $schoolClass->subjects_count }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="text-secondary py-4">Nenhuma turma cadastrada para este ano letivo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
