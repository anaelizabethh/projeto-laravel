@extends('layouts.admin')

@section('title', 'Alunos — EduConnect')
@section('page-title', 'Alunos')

@section('content')
    <div class="admin-section-heading">
        <div>
            <h2>Alunos</h2>
            <p>Cadastre e gerencie as contas e matrículas dos alunos.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.students.create') }}"><i class="bi bi-person-plus me-2" aria-hidden="true"></i>Novo aluno</a>
    </div>

    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr><th>Matrícula</th><th>Aluno</th><th>Turmas</th><th>Contato</th><th class="text-end">Ações</th></tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->studentProfile?->registration_number ?? 'Pendente' }}</td>
                            <td><strong>{{ $student->name }}</strong><br><span class="text-secondary small">{{ $student->email }}</span></td>
                            <td>{{ $student->schoolClasses->pluck('name')->join(', ') ?: 'Sem turma' }}</td>
                            <td>{{ $student->studentProfile?->phone ?? '—' }}</td>
                            <td>
                                <div class="admin-action-group justify-content-end">
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.students.show', $student) }}" aria-label="Visualizar aluno">Ver</a>
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.students.edit', $student) }}" aria-label="Editar aluno">Editar</a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Excluir este aluno também removerá seus vínculos acadêmicos, notas e frequências. Deseja continuar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="admin-empty-state"><i class="bi bi-people" aria-hidden="true"></i><p>Nenhum aluno cadastrado.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $students->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
