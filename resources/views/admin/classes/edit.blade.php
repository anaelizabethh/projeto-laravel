@extends('layouts.admin')

@section('title', 'Editar turma — EduConnect')
@section('page-title', 'Editar turma')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Editar {{ $schoolClass->name }}</h2><p>Atualize o ano letivo, os professores e os alunos.</p></div>
        <a class="btn btn-soft" href="{{ route('admin.classes.show', $schoolClass) }}">Voltar aos detalhes</a>
    </div>
    <section class="admin-form-card">
        @include('admin.classes._form')
    </section>
@endsection
