@extends('layouts.admin')

@section('title', 'Disciplinas — EduConnect')
@section('page-title', 'Disciplinas')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Disciplinas</h2><p>Cadastre matérias e defina responsáveis por turma.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.subjects.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Nova disciplina</a>
    </div>
    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Código</th><th>Disciplina</th><th>Turmas vinculadas</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>
                            <td><span class="admin-role-pill">{{ $subject->code }}</span></td>
                            <td><strong>{{ $subject->name }}</strong></td>
                            <td>{{ $subject->classes_count }}</td>
                            <td>
                                <div class="admin-action-group justify-content-end">
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.subjects.show', $subject) }}">Ver</a>
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.subjects.assignments.edit', $subject) }}">Associar turmas</a>
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.subjects.edit', $subject) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Excluir esta disciplina também removerá suas associações e notas vinculadas. Deseja continuar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="admin-empty-state"><i class="bi bi-journal-bookmark" aria-hidden="true"></i><p>Nenhuma disciplina cadastrada.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $subjects->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
