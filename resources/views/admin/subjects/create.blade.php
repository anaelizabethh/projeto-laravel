@extends('layouts.admin')

@section('title', 'Cadastrar disciplina — EduConnect')
@section('page-title', 'Nova disciplina')

@section('content')
    <div class="admin-section-heading"><div><h2>Cadastrar disciplina</h2><p>Depois, associe a disciplina às turmas e aos professores responsáveis.</p></div></div>
    <section class="admin-form-card">
        @include('admin.subjects._form', ['subject' => null])
    </section>
@endsection
