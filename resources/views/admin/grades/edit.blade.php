@extends('layouts.admin')

@section('title', 'Editar nota — EduConnect')
@section('page-title', 'Editar nota')

@section('content')
    <div class="admin-section-heading"><div><h2>Editar avaliação</h2><p>Atualize a nota registrada.</p></div></div>
    <section class="admin-form-card">
        @include('admin.grades._form')
    </section>
@endsection
