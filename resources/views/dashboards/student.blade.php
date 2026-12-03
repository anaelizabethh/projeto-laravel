@extends('layouts.app')

@section('title', 'Painel do aluno — EduConnect')

@section('content')
@php
    $firstName = \Illuminate\Support\Str::of($student->name)->trim()->before(' ');
@endphp
    <section class="student-dashboard section-space">
        <div class="container">
            <div class="student-welcome-card mb-4">
                <div>
                    <span class="eyebrow"><i class="bi bi-backpack" aria-hidden="true"></i> Área do aluno</span>
                    <h1 class="mt-3 mb-2">Olá, {{ $firstName }}!</h1>
                    <p class="mb-1">Acompanhe seu desempenho no ano letivo de {{ $academicYear }}.</p>
                    <span class="student-registration">Matrícula: {{ $student->studentProfile?->registration_number ?? 'Não informada' }}</span>
                </div>
                <span class="student-profile-placeholder" aria-label="Perfil de {{ $student->name }}">
                    {{ mb_substr($student->name, 0, 1) }}
                </span>
            </div>

            <div class="student-panel mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <span class="text-secondary small d-block">Matrícula</span>
                        <strong>{{ $student->studentProfile?->registration_number ?? 'Não informada' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <span class="text-secondary small d-block">Turma</span>
                        <strong>{{ $classes->first()?->name ?? 'Não informada' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <span class="text-secondary small d-block">Curso</span>
                        <strong>{{ $student->studentProfile?->course ?? 'Não informado' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <span class="text-secondary small d-block">Ano letivo</span>
                        <strong>{{ $academicYear }}</strong>
                    </div>
                    <div class="col-md-6">
                        <span class="text-secondary small d-block">Ano</span>
                        <strong>{{ $student->studentProfile?->grade_level ?? 'Não informado' }}</strong>
                    </div>
                    <div class="col-md-6">
                        <span class="text-secondary small d-block">Turno</span>
                        <strong>{{ $student->studentProfile?->shift ?? 'Não informado' }}</strong>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-4">
                    <article class="student-stat-card">
                        <span class="student-stat-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></span>
                        <div>
                            <span>Média geral</span>
                            <strong>{{ $generalAverage === null ? '—' : number_format($generalAverage, 1, ',', '.') }}</strong>
                            <small>Média das notas trimestrais registradas</small>
                        </div>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <article class="student-stat-card">
                        <span class="student-stat-icon"><i class="bi bi-calendar2-x" aria-hidden="true"></i></span>
                        <div>
                            <span>Índice de faltas</span>
                            <strong>{{ $absencePercentage === null ? '—' : number_format($absencePercentage, 0, ',', '.').'%' }}</strong>
                            <small>Percentual de ausência no período</small>
                        </div>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <article class="student-stat-card">
                        <span class="student-stat-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                        <div>
                            <span>Frequência escolar</span>
                            <strong>{{ $frequencyPercentage === null ? '—' : number_format($frequencyPercentage, 0, ',', '.').'%' }}</strong>
                            <small>Presença no período letivo</small>
                        </div>
                    </article>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-7">
                    <section class="student-panel h-100">
                        <div class="student-panel-heading">
                            <div><h2>Desempenho por matéria</h2><p>Média disponível de cada matéria em 2026.</p></div>
                        </div>
                        @forelse ($subjects as $row)
                            @if ($row['average'] !== null)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <strong>{{ $row['subject']->name }}</strong>
                                        <span>{{ number_format($row['average'], 1, ',', '.') }}</span>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="{{ $row['subject']->name }}" aria-valuemin="0" aria-valuemax="10" aria-valuenow="{{ $row['average'] }}">
                                        <div class="progress-bar" style="width: {{ min(100, max(0, (float) $row['average'] * 10)) }}%; background: linear-gradient(90deg, #6540a4, #9576d8);"></div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="student-empty-state">Nenhuma nota registrada.</div>
                        @endforelse
                    </section>
                </div>
                <div class="col-lg-5">
                    <section class="student-panel h-100">
                        <div class="student-panel-heading">
                            <div><h2>Faltas e frequência</h2><p>Resumo visual do período letivo.</p></div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-1"><strong>Frequência</strong><span>{{ $frequencyPercentage === null ? '—' : number_format($frequencyPercentage, 0, ',', '.').'%' }}</span></div>
                            <div class="progress" style="height: 14px;">
                                <div class="progress-bar" style="width: {{ $frequencyPercentage ?? 0 }}%; background: #6540a4;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between mb-1"><strong>Ausência</strong><span>{{ $absencePercentage === null ? '—' : number_format($absencePercentage, 0, ',', '.').'%' }}</span></div>
                            <div class="progress" style="height: 14px;">
                                <div class="progress-bar" style="width: {{ $absencePercentage ?? 0 }}%; background: #d977ab;"></div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <section class="student-panel mb-4">
                <div class="student-panel-heading">
                    <div><h2>Faltas por matéria e trimestre</h2><p>Faltas justificadas (FJ) e não justificadas (FNJ).</p></div>
                </div>
                <div class="table-responsive">
                    <table class="table student-table align-middle mb-0">
                        <thead><tr><th>Matéria</th><th class="text-center">Trimestre</th><th class="text-center">FJ</th><th class="text-center">FNJ</th></tr></thead>
                        <tbody>
                            @forelse ($absenceDetails as $absence)
                                <tr>
                                    <td><strong>{{ $absence->subject?->name ?? 'Falta geral' }}</strong></td>
                                    <td class="text-center">{{ $absence->trimester ? $absence->trimester.'º trimestre' : 'Não informado' }}</td>
                                    <td class="text-center">{{ $absence->absence_type === 'justificada' ? '1' : '—' }}</td>
                                    <td class="text-center">{{ $absence->absence_type === 'nao_justificada' ? '1' : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-4">Não há ocorrências de faltas por matéria registradas no banco de dados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="row g-4">
                <div class="col-lg-5">
                    <section class="student-panel h-100">
                        <div class="student-panel-heading">
                            <div><h2>Minhas turmas</h2><p>Turmas associadas ao seu cadastro.</p></div>
                        </div>
                        <div class="student-class-list">
                            @forelse ($classes as $schoolClass)
                                <article class="student-class-item">
                                    <span class="student-class-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                                    <div>
                                        <strong>{{ $schoolClass->name }}{{ $schoolClass->section ? ' · '.$schoolClass->section : '' }}</strong>
                                        <small>{{ $schoolClass->teachers->pluck('name')->join(', ') ?: 'Professor não informado' }}</small>
                                    </div>
                                </article>
                            @empty
                                <div class="student-empty-state">Você ainda não está associado a uma turma neste ano letivo.</div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <div class="col-lg-7">
                    <section class="student-panel h-100">
                        <div class="student-panel-heading">
                            <div><h2>Meu Boletim</h2><p>Notas de 2026 registradas no banco de dados.</p></div>
                        </div>
                        @forelse ($reportSections as $section)
                            <div class="mt-3">
                                <h3 class="h6 fw-bold mb-2">{{ $section['title'] }}</h3>
                                <div class="table-responsive">
                                    <table class="table student-table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Matéria</th>
                                                <th class="text-center">1º tri.</th>
                                                <th class="text-center">2º tri.</th>
                                                <th class="text-center">3º tri.</th>
                                                <th class="text-center">Média</th>
                                                <th class="text-center">Nota final</th>
                                                <th>Situação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($section['rows'] as $row)
                                                <tr>
                                                    <td><strong>{{ $row['subject']->name }}</strong></td>
                                                    @foreach ([1, 2, 3] as $trimester)
                                                        <td class="text-center">
                                                            @if ($row['trimesters'][$trimester])
                                                                <strong>{{ number_format((float) $row['trimesters'][$trimester]->score, 1, ',', '.') }}</strong>
                                                                <small class="d-block text-secondary">{{ $row['trimesters'][$trimester]->assessment }}</small>
                                                            @else
                                                                <span class="text-secondary">Sem nota</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    <td class="text-center">
                                                        {{ $row['annualAverage'] === null ? 'Pendente' : number_format($row['annualAverage'], 2, ',', '.') }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $row['final'] === null ? 'Pendente' : number_format($row['final'], 2, ',', '.') }}
                                                    </td>
                                                    <td>{{ $row['situation'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <div class="student-empty-state">As matérias aparecerão após sua matrícula em uma turma.</div>
                        @endforelse
                    </section>
                </div>

                <div class="col-lg-6">
                    <section class="student-panel h-100">
                        <div class="student-panel-heading"><div><h2>Avisos da escola</h2><p>Comunicados publicados para suas turmas.</p></div></div>
                        <div class="student-class-list">
                            @forelse ($announcements as $announcement)
                                <article class="student-announcement">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong>{{ $announcement->title }}</strong>
                                        <time datetime="{{ $announcement->published_at->toIso8601String() }}">{{ $announcement->published_at->format('d/m/Y') }}</time>
                                    </div>
                                    <small>{{ $announcement->schoolClass->name }} · {{ $announcement->publisher?->name ?? 'Equipe escolar' }}</small>
                                    <p>{{ $announcement->body }}</p>
                                </article>
                            @empty
                                <div class="student-empty-state">Não há avisos publicados para suas turmas.</div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <div class="col-lg-6">
                    <section class="student-panel h-100">
                        <div class="student-panel-heading"><div><h2>Calendário escolar</h2><p>Próximos eventos publicados pela escola.</p></div></div>
                        <div class="student-class-list">
                            @forelse ($events as $event)
                                <article class="student-event">
                                    <time datetime="{{ $event->starts_at->toIso8601String() }}">
                                        <strong>{{ $event->starts_at->format('d') }}</strong>
                                        <span>{{ $event->starts_at->format('m/Y') }}</span>
                                    </time>
                                    <div><strong>{{ $event->title }}</strong><small>{{ $event->starts_at->format('d/m/Y H:i') }}{{ $event->location ? ' · '.$event->location : '' }}</small></div>
                                </article>
                            @empty
                                <div class="student-empty-state">Não há eventos escolares futuros publicados.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
@endsection
