@extends('layouts.app')

@section('title', 'Painel do professor — EduConnect')

@section('content')
    <section class="teacher-dashboard section-space">
        <div class="container">
            <div class="teacher-welcome-card mb-4">
                <div class="teacher-welcome-copy">
                    <span class="eyebrow"><i class="bi bi-person-workspace" aria-hidden="true"></i> Área do professor</span>
                    <h1 class="mt-3 mb-2">Olá, {{ $teacher->name }}</h1>
                    <p class="mb-0">Acompanhe suas turmas e atividades letivas de {{ $academicYear }}.</p>
                </div>
                @if ($teacher->profile_photo_path)
                    <img class="teacher-profile-photo" src="{{ Storage::disk('public')->url($teacher->profile_photo_path) }}" alt="Foto de {{ $teacher->name }}">
                @else
                    <span class="teacher-profile-placeholder" aria-label="Foto de perfil não cadastrada">
                        {{ mb_substr($teacher->name, 0, 1) }}
                    </span>
                @endif
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-4">
                    <article class="teacher-stat-card">
                        <span class="teacher-stat-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                        <div><span>Turmas neste ano</span><strong>{{ $classes->count() }}</strong></div>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <article class="teacher-stat-card">
                        <span class="teacher-stat-icon"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></span>
                        <div><span>Disciplinas responsáveis</span><strong>{{ $assignments->pluck('subject_id')->unique()->count() }}</strong></div>
                    </article>
                </div>
                <div class="col-sm-6 col-xl-4">
                    <article class="teacher-stat-card">
                        <span class="teacher-stat-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                        <div><span>Alunos nas turmas</span><strong>{{ $studentCount }}</strong></div>
                    </article>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <section class="teacher-panel h-100">
                        <div class="teacher-panel-heading">
                            <div><h2>Minhas turmas</h2><p>Turmas associadas ao seu perfil no ano letivo atual.</p></div>
                            <a class="btn btn-soft btn-sm" href="{{ route('teacher.classes.index') }}">Ver todas</a>
                        </div>
                        <div class="row g-3">
                            @forelse ($classes as $schoolClass)
                                <div class="col-md-6">
                                    <a class="teacher-class-card" href="{{ route('teacher.classes.show', $schoolClass) }}">
                                        <span class="teacher-class-icon"><i class="bi bi-easel2" aria-hidden="true"></i></span>
                                        <strong>{{ $schoolClass->name }}{{ $schoolClass->section ? ' · '.$schoolClass->section : '' }}</strong>
                                        <span>{{ $schoolClass->students->count() }} {{ $schoolClass->students->count() === 1 ? 'aluno' : 'alunos' }} · {{ $schoolClass->subjectAssignments->count() }} {{ $schoolClass->subjectAssignments->count() === 1 ? 'disciplina' : 'disciplinas' }}</span>
                                    </a>
                                </div>
                            @empty
                                <div class="col-12"><div class="teacher-empty-state">Nenhuma turma foi associada a você para {{ $academicYear }}.</div></div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <div class="col-lg-5">
                    <section class="teacher-panel h-100">
                        <div class="teacher-panel-heading"><div><h2>Disciplinas responsáveis</h2><p>Associações registradas pela escola.</p></div></div>
                        <div class="teacher-list">
                            @forelse ($assignments as $assignment)
                                <div class="teacher-list-item">
                                    <span class="teacher-list-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
                                    <div><strong>{{ $assignment->subject->name }}</strong><small>{{ $assignment->schoolClass->name }}{{ $assignment->schoolClass->section ? ' · '.$assignment->schoolClass->section : '' }}</small></div>
                                </div>
                            @empty
                                <div class="teacher-empty-state">Ainda não há disciplinas atribuídas ao seu perfil.</div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <div class="col-lg-6">
                    <section class="teacher-panel h-100">
                        <div class="teacher-panel-heading"><div><h2>Calendário escolar</h2><p>Próximos eventos publicados pela escola.</p></div></div>
                        <div class="teacher-list">
                            @forelse ($events as $event)
                                <article class="teacher-calendar-item">
                                    <time datetime="{{ $event->starts_at->toIso8601String() }}">
                                        <strong>{{ $event->starts_at->format('d') }}</strong>
                                        <span>{{ $event->starts_at->translatedFormat('M') }}</span>
                                    </time>
                                    <div>
                                        <strong>{{ $event->title }}</strong>
                                        <small>{{ $event->starts_at->format('d/m/Y H:i') }}@if ($event->location) · {{ $event->location }}@endif</small>
                                        @if ($event->description)<p>{{ $event->description }}</p>@endif
                                    </div>
                                </article>
                            @empty
                                <div class="teacher-empty-state">Não há eventos escolares futuros publicados.</div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <div class="col-lg-6">
                    <section class="teacher-panel h-100">
                        <div class="teacher-panel-heading">
                            <div><h2>Avisos recentes</h2><p>Comunicados das turmas em que você leciona.</p></div>
                            <a class="btn btn-soft btn-sm" href="{{ route('teacher.announcements.index') }}">Gerenciar</a>
                        </div>
                        <div class="teacher-list">
                            @forelse ($announcements as $announcement)
                                <article class="teacher-announcement-item">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong>{{ $announcement->title }}</strong>
                                        <time class="text-secondary small" datetime="{{ $announcement->published_at->toIso8601String() }}">{{ $announcement->published_at->format('d/m/Y H:i') }}</time>
                                    </div>
                                    <span class="teacher-announcement-class">{{ $announcement->schoolClass->name }}{{ $announcement->schoolClass->section ? ' · '.$announcement->schoolClass->section : '' }}</span>
                                    <p>{{ $announcement->body }}</p>
                                </article>
                            @empty
                                <div class="teacher-empty-state">Nenhum aviso foi publicado para suas turmas.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
@endsection
