@extends('layouts.admin')

@section('title', $event->title.' — EduConnect')
@section('page-title', 'Evento escolar')

@section('content')
    <div class="admin-section-heading">
        <div><h2>{{ $event->title }}</h2><p>{{ $event->starts_at->format('d/m/Y H:i') }}@if ($event->ends_at) – {{ $event->ends_at->format('d/m/Y H:i') }}@endif</p></div>
        <a class="btn btn-primary" href="{{ route('admin.calendar.edit', $event) }}"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Editar</a>
    </div>
    <section class="admin-panel">
        <div class="row g-4">
            <div class="col-md-6"><span class="text-secondary small d-block">Local</span><strong>{{ $event->location ?: 'Não informado' }}</strong></div>
            <div class="col-md-6"><span class="text-secondary small d-block">Visibilidade</span><strong>{{ $event->is_published ? 'Publicado' : 'Rascunho' }}</strong></div>
            <div class="col-12"><span class="text-secondary small d-block">Descrição</span><p class="mb-0">{{ $event->description ?: 'Sem descrição.' }}</p></div>
        </div>
    </section>
    <div class="d-flex flex-wrap gap-2 mt-3">
        <a class="btn btn-soft" href="{{ route('admin.calendar.index') }}">Voltar ao calendário</a>
        <form method="POST" action="{{ route('admin.calendar.destroy', $event) }}" onsubmit="return confirm('Excluir este evento do calendário?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger" type="submit">Excluir evento</button>
        </form>
    </div>
@endsection
