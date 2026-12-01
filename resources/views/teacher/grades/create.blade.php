@extends('layouts.app')

@section('title', 'Registrar nota — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container teacher-form-container">
            <div class="teacher-page-heading"><div><span class="eyebrow">Avaliações</span><h1>Registrar nota</h1><p>Apenas disciplinas atribuídas a você estão disponíveis.</p></div></div>
            <section class="teacher-panel">@include('teacher.grades._form', ['grade' => null])</section>
        </div>
    </section>
@endsection
