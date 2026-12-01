@extends('layouts.admin')

@section('title', 'Turmas — EduConnect')
@section('page-title', 'Turmas')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Turmas</h2><p>Organize alunos e professores por ano letivo.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.classes.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Nova turma</a>
    </div>
    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Turma</th><th>Ano letivo</th><th>Alunos</th><th>Professores</th><th>Disciplinas</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                    @forelse ($classes as $schoolClass)
                        <tr>
                            <td><strong>{{ $schoolClass->name }} {{ $schoolClass->section }}</strong></td>
                            <td>{{ $schoolClass->school_year }}</td>
                            <td>{{ $schoolClass->students_count }}</td>
                            <td>{{ $schoolClass->teachers_count }}</td>
                            <td>{{ $schoolClass->subjects_count }}</td>
                            <td>
                                <div class="admin-action-group justify-content-end">
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.classes.show', $schoolClass) }}">Ver</a>
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.classes.edit', $schoolClass) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.classes.destroy', $schoolClass) }}" onsubmit="return confirm('Excluir esta turma também removerá matrículas, notas e frequências vinculadas. Deseja continuar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="admin-empty-state"><i class="bi bi-easel2" aria-hidden="true"></i><p>Nenhuma turma cadastrada.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $classes->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
