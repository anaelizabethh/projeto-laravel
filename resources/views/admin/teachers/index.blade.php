@extends('layouts.admin')

@section('title', 'Professores — EduConnect')
@section('page-title', 'Professores')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Professores</h2><p>Contas e turmas associadas aos professores.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.teachers.create') }}"><i class="bi bi-person-plus me-2" aria-hidden="true"></i>Novo professor</a>
    </div>
    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Professor</th><th>Turmas</th><th>Disciplinas atribuídas</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td><strong>{{ $teacher->name }}</strong><br><span class="text-secondary small">{{ $teacher->email }}</span></td>
                            <td>{{ $teacher->teachingClasses->count() }}</td>
                            <td>{{ $teacher->teachingClasses->flatMap->subjects->unique('id')->count() }}</td>
                            <td>
                                <div class="admin-action-group justify-content-end">
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.teachers.show', $teacher) }}">Ver</a>
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.teachers.edit', $teacher) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Excluir este professor também removerá suas associações com turmas. Deseja continuar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="admin-empty-state"><i class="bi bi-person-workspace" aria-hidden="true"></i><p>Nenhum professor cadastrado.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $teachers->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
