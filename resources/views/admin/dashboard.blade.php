@extends('layouts.admin')

@section('title', 'Dashboard administrativo — EduConnect')
@section('page-title', 'Dashboard')

@section('content')
    <section class="admin-welcome">
        <div>
            <h2>Olá, {{ auth()->user()->name }}</h2>
            <p>{{ $schoolName ?: 'Visão geral da gestão escolar' }} · Ano letivo {{ $year }}</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.settings.edit') }}"><i class="bi bi-sliders me-2" aria-hidden="true"></i>Configurar escola</a>
    </section>

    <section class="row g-3 mb-4" aria-label="Indicadores escolares">
        <div class="col-6 col-xl-3">
            <article class="admin-stat-card">
                <span class="admin-stat-icon purple"><i class="bi bi-people" aria-hidden="true"></i></span>
                <span class="admin-stat-label">Alunos</span>
                <strong class="admin-stat-value">{{ number_format($totalStudents, 0, ',', '.') }}</strong>
                <span class="admin-stat-note">Contas cadastradas</span>
            </article>
        </div>
        <div class="col-6 col-xl-3">
            <article class="admin-stat-card">
                <span class="admin-stat-icon lilac"><i class="bi bi-person-workspace" aria-hidden="true"></i></span>
                <span class="admin-stat-label">Professores</span>
                <strong class="admin-stat-value">{{ number_format($totalTeachers, 0, ',', '.') }}</strong>
                <span class="admin-stat-note">Contas cadastradas</span>
            </article>
        </div>
        <div class="col-6 col-xl-3">
            <article class="admin-stat-card">
                <span class="admin-stat-icon blue"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                <span class="admin-stat-label">Turmas</span>
                <strong class="admin-stat-value">{{ number_format($totalClasses, 0, ',', '.') }}</strong>
                <span class="admin-stat-note">Ano letivo {{ $year }}</span>
            </article>
        </div>
        <div class="col-6 col-xl-3">
            <article class="admin-stat-card">
                <span class="admin-stat-icon peach"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></span>
                <span class="admin-stat-label">Disciplinas</span>
                <strong class="admin-stat-value">{{ number_format($totalSubjects, 0, ',', '.') }}</strong>
                <span class="admin-stat-note">Cadastradas no sistema</span>
            </article>
        </div>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-12 col-xl-6">
            <article class="admin-panel h-100">
                <div class="admin-panel-heading">
                    <div>
                        <h2>Desempenho escolar</h2>
                        <p>Média das avaliações registradas · escala de 0 a 10</p>
                    </div>
                    <span class="admin-chart-summary">{{ $averagePerformance === null ? '—' : number_format($averagePerformance, 2, ',', '.') }}</span>
                </div>
                @if ($hasPerformanceData)
                    <div class="admin-chart-wrap"><canvas id="performanceChart" data-values="{{ json_encode($monthlyPerformance) }}" aria-label="Gráfico mensal de médias das avaliações" role="img"></canvas></div>
                @else
                    <div class="admin-empty-chart"><i class="bi bi-graph-up" aria-hidden="true"></i><span>As médias aparecerão após o lançamento de notas.</span></div>
                @endif
            </article>
        </div>
        <div class="col-12 col-xl-6">
            <article class="admin-panel h-100">
                <div class="admin-panel-heading">
                    <div>
                        <h2>Frequência</h2>
                        <p>Presenças registradas no ano letivo</p>
                    </div>
                    <span class="admin-chart-summary">{{ $attendanceRate === null ? '—' : number_format($attendanceRate, 1, ',', '.'). '%' }}</span>
                </div>
                @if ($hasAttendanceData)
                    <div class="admin-chart-wrap"><canvas id="attendanceChart" data-values="{{ json_encode($monthlyAttendance) }}" aria-label="Gráfico mensal de frequência escolar" role="img"></canvas></div>
                @else
                    <div class="admin-empty-chart"><i class="bi bi-calendar2-check" aria-hidden="true"></i><span>A frequência será calculada após o primeiro registro.</span></div>
                @endif
            </article>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-heading">
            <div>
                <h2>Atividades recentes</h2>
                <p>Alterações realizadas no painel administrativo</p>
            </div>
        </div>
        @if ($recentActivities->isNotEmpty())
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead><tr><th>Atividade</th><th>Responsável</th><th>Data e hora</th></tr></thead>
                    <tbody>
                        @foreach ($recentActivities as $activity)
                            <tr>
                                <td><i class="bi bi-dot me-1 text-primary" aria-hidden="true"></i>{{ $activity->description }}</td>
                                <td>{{ $activity->user?->name ?? 'Conta removida' }}</td>
                                <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="admin-empty-state"><i class="bi bi-clock-history" aria-hidden="true"></i><p>Nenhuma atividade registrada até o momento.</p></div>
        @endif
    </section>
@endsection
