@extends('layouts.admin')

@section('title', 'Calendário escolar — EduConnect')
@section('page-title', 'Calendário escolar')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Eventos escolares</h2><p>Eventos publicados aparecem no painel dos professores.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.calendar.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Novo evento</a>
    </div>
    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Evento</th><th>Data</th><th>Local</th><th>Visibilidade</th><th></th></tr></thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td><strong>{{ $event->title }}</strong></td>
                            <td>{{ $event->starts_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $event->location ?: '—' }}</td>
                            <td><span class="badge {{ $event->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $event->is_published ? 'Publicado' : 'Rascunho' }}</span></td>
                            <td class="text-end"><a class="btn btn-soft btn-sm" href="{{ route('admin.calendar.show', $event) }}">Abrir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">Nenhum evento cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $events->links() }}</div>
    </section>
@endsection
