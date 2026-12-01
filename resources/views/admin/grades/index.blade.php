@extends('layouts.admin')

@section('title', 'Notas — EduConnect')
@section('page-title', 'Notas')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Notas</h2><p>Registre e consulte avaliações das disciplinas.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.grades.create') }}"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Lançar nota</a>
    </div>
    <section class="admin-panel">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead><tr><th>Data</th><th>Aluno</th><th>Turma / disciplina</th><th>Avaliação</th><th>Nota</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                    @forelse ($grades as $grade)
                        <tr>
                            <td>{{ $grade->assessed_at->format('d/m/Y') }}</td>
                            <td>{{ $grade->student->name }}</td>
                            <td>{{ $grade->assignment->schoolClass->name }} · {{ $grade->assignment->subject->name }}</td>
                            <td>{{ $grade->assessment }}</td>
                            <td><strong>{{ number_format((float) $grade->score, 2, ',', '.') }}</strong></td>
                            <td>
                                <div class="admin-action-group justify-content-end">
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.grades.show', $grade) }}">Ver</a>
                                    <a class="btn btn-sm btn-soft" href="{{ route('admin.grades.edit', $grade) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.grades.destroy', $grade) }}" onsubmit="return confirm('Excluir esta nota?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="admin-empty-state"><i class="bi bi-card-checklist" aria-hidden="true"></i><p>Nenhuma avaliação lançada para este ano letivo.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $grades->links('pagination::bootstrap-5') }}</div>
    </section>
@endsection
