@extends('layouts.admin')

@section('title', 'Editar professor — EduConnect')
@section('page-title', 'Editar professor')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Editar professor</h2><p>Atualize os dados de {{ $teacher->name }}.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.teachers.show', $teacher) }}">Voltar ao perfil</a>
    </div>
    <section class="admin-form-card">
        @include('admin.teachers._form', ['teacher' => $teacher])
    </section>
@endsection
