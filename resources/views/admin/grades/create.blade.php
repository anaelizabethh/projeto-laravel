@extends('layouts.admin')

@section('title', 'Lançar nota — EduConnect')
@section('page-title', 'Lançar nota')

@section('content')
    <div class="admin-section-heading"><div><h2>Registrar avaliação</h2><p>As notas são lançadas na escala de 0 a 10.</p></div></div>
    <section class="admin-form-card">
        @include('admin.grades._form', ['grade' => null])
    </section>
@endsection
