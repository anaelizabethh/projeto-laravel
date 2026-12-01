@extends('layouts.admin')

@section('title', 'Editar disciplina — EduConnect')
@section('page-title', 'Editar disciplina')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Editar {{ $subject->name }}</h2><p>Atualize as informações da disciplina.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.subjects.show', $subject) }}">Voltar aos detalhes</a>
    </div>
    <section class="admin-form-card">
        @include('admin.subjects._form')
    </section>
@endsection
