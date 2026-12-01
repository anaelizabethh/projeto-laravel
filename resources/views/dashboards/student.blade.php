@extends('layouts.app')

@section('title', 'Painel do aluno — EduConnect')

@section('content')
    <section class="student-dashboard section-space">
        <div class="container">
            <div class="student-welcome-card mb-4">
                <div>
                    <span class="eyebrow"><i class="bi bi-backpack" aria-hidden="true"></i> Área do aluno</span>
                    <h1 class="mt-3 mb-2">Olá, {{ $student->name }}</h1>
                    <p class="mb-1">Acompanhe seu desempenho no ano letivo de {{ $academicYear }}.</p>
                    <span class="student-registration">Matrícula: {{ $student->studentProfile?->registration_number ?? 'Não informada' }}</span>
                </div>
                <span class="student-profile-placeholder" aria-label="Perfil de {{ $student->name }}">
                    {{ mb_substr($student->name, 0, 1) }}
                </span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-4">
                    <article class="student-stat-card">
                        <span class="student-stat-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></span>
                        <div>
                            <span>Média geral</span>
                            <strong>{{ $generalAverage === null ? '—' : number_format($generalAverage, 2, ',', '.') }}</strong>
                            <small>Média simples das matérias com notas</small>
                        </div>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <article class="student-stat-card">
                        <span class="student-stat-icon"><i class="bi bi-calendar2-x" aria-hidden="true"></i></span>
                        <div>
                            <span>Índice de faltas</span>
                            <strong>{{ $absenceIndex === null ? '—' : number_format($absenceIndex, 1, ',', '.').'%' }}</strong>
                            <small>{{ $absenceCount }} falta(s) em {{ $attendanceCount }} registro(s)</small>
                        </div>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <article class="student-stat-card">
                        <span class="student-stat-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                        <div>
                            <span>Turmas no ano letivo</span>
                            <strong>{{ $classes->count() }}</strong>
                            <small>Vínculos escolares ativos em {{ $academicYear }}</small>
                        </div>
                    </article>
                </div>
            </div>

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
                            <div><h2>Boletim escolar</h2><p>Médias calculadas com as avaliações registradas no banco de dados.</p></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table student-table align-middle mb-0">
                                <thead><tr><th>Matéria</th><th>Avaliações</th><th class="text-end">Média</th></tr></thead>
                                <tbody>
                                    @forelse ($subjects as $row)
                                        <tr>
                                            <td>
                                                <strong>{{ $row['subject']->name }}</strong>
                                                <small class="student-subject-classes">{{ $row['classes']->pluck('name')->unique()->join(', ') }}</small>
                                            </td>
                                            <td>
                                                @forelse ($row['grades'] as $grade)
                                                    <span class="student-assessment">
                                                        {{ $grade->assessment }}:
                                                        <strong>{{ number_format((float) $grade->score, 2, ',', '.') }}</strong>
                                                    </span>
                                                @empty
                                                    <span class="text-secondary">Sem avaliações</span>
                                                @endforelse
                                            </td>
                                            <td class="text-end">
                                                @if ($row['average'] === null)
                                                    <span class="text-secondary">—</span>
                                                @else
                                                    <span class="student-average">{{ number_format($row['average'], 2, ',', '.') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-secondary py-5">As matérias aparecerão após sua matrícula em uma turma.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($subjects->isNotEmpty() && $subjects->every(fn ($row) => $row['average'] === null))
                            <p class="student-report-note mb-0">Ainda não há notas lançadas para suas matérias.</p>
                        @endif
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
