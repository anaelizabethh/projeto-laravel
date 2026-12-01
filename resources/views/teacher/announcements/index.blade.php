@extends('layouts.app')

@section('title', 'Avisos das turmas — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <div class="teacher-page-heading">
                <div><span class="eyebrow"><i class="bi bi-megaphone" aria-hidden="true"></i> Área do professor</span><h1>Avisos das turmas</h1><p>Publique e consulte comunicados das turmas em que leciona.</p></div>
                <a class="btn btn-primary" href="{{ route('teacher.announcements.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Novo aviso</a>
            </div>
            <section class="teacher-panel">
                <div class="teacher-list">
                    @forelse ($announcements as $announcement)
                        <article class="teacher-announcement-item">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                <div><h2>{{ $announcement->title }}</h2><span class="teacher-announcement-class">{{ $announcement->schoolClass->name }}{{ $announcement->schoolClass->section ? ' · '.$announcement->schoolClass->section : '' }}</span></div>
                                <div class="d-flex align-items-center gap-2">
                                    <time class="text-secondary small" datetime="{{ $announcement->published_at->toIso8601String() }}">{{ $announcement->published_at->format('d/m/Y H:i') }}</time>
                                    @if ($announcement->published_by === auth()->id())
                                        <a class="btn btn-soft btn-sm" href="{{ route('teacher.announcements.edit', $announcement) }}">Editar</a>
                                        <form method="POST" action="{{ route('teacher.announcements.destroy', $announcement) }}" onsubmit="return confirm('Remover este aviso?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm" type="submit">Excluir</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <p>{{ $announcement->body }}</p>
                            <small class="text-secondary">Publicado por {{ $announcement->publisher?->name ?? 'Equipe escolar' }}</small>
                        </article>
                    @empty
                        <div class="teacher-empty-state">Ainda não há avisos para suas turmas.</div>
                    @endforelse
                </div>
                <div class="mt-3">{{ $announcements->links() }}</div>
            </section>
        </div>
    </section>
@endsection
