@extends('layouts.admin')

@section('title', 'Editar aluno — EduConnect')
@section('page-title', 'Editar aluno')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Editar aluno</h2><p>Atualize os dados de {{ $student->name }}.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.students.show', $student) }}">Voltar ao perfil</a>
    </div>
    <section class="admin-form-card">
        @include('admin.students._form', ['student' => $student])
    </section>
@endsection
