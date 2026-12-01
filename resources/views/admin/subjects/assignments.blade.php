@extends('layouts.admin')

@section('title', 'Associar disciplina — EduConnect')
@section('page-title', 'Associações da disciplina')

@section('content')
    <div class="admin-section-heading">
        <div><h2>{{ $subject->name }}</h2><p>Escolha uma turma e um professor responsável para cada associação.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.subjects.show', $subject) }}">Voltar à disciplina</a>
    </div>
    @if ($classes->isEmpty())
        <section class="admin-panel"><div class="admin-empty-state"><i class="bi bi-easel2" aria-hidden="true"></i><p>Cadastre uma turma antes de associar disciplinas.</p><a class="btn btn-primary" href="{{ route('admin.classes.create') }}">Criar turma</a></div></section>
    @else
        <section class="admin-form-card">
            <form method="POST" action="{{ route('admin.subjects.assignments.update', $subject) }}">
                @csrf
                @method('PUT')
                @php
                    $selectedAssignments = old('assignments', []);
                    $selectedAssignments = is_array($selectedAssignments) ? $selectedAssignments : [];
                @endphp
                @foreach ($classes as $schoolClass)
                    @php($currentAssignment = $subject->assignments->firstWhere('school_class_id', $schoolClass->id))
                    <div class="row g-3 align-items-center py-3 border-bottom">
                        <div class="col-md-5">
                            <strong>{{ $schoolClass->name }} {{ $schoolClass->section }}</strong>
                            <span class="text-secondary small d-block">Ano letivo {{ $schoolClass->school_year }}</span>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label" for="assignment_{{ $schoolClass->id }}">Professor responsável</label>
                            <select class="form-select" id="assignment_{{ $schoolClass->id }}" name="assignments[{{ $schoolClass->id }}]">
                                <option value="">Não associar nesta turma</option>
                                @foreach ($schoolClass->teachers as $teacher)
                                    <option value="{{ $teacher->id }}" @selected(($selectedAssignments[$schoolClass->id] ?? $currentAssignment?->teacher_id) == $teacher->id)>
                                        {{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($schoolClass->teachers->isEmpty())
                                <div class="form-text">Associe um professor à turma antes de selecioná-lo aqui.</div>
                            @endif
                        </div>
                    </div>
                @endforeach
                @error('assignments')<div class="text-danger small mt-3">{{ $message }}</div>@enderror
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">Salvar associações</button>
                    <a class="btn btn-soft" href="{{ route('admin.subjects.show', $subject) }}">Cancelar</a>
                </div>
            </form>
        </section>
    @endif
@endsection
