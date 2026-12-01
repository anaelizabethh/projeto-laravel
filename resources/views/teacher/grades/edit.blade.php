@extends('layouts.app')

@section('title', 'Editar nota — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container teacher-form-container">
            <div class="teacher-page-heading"><div><span class="eyebrow">Avaliações</span><h1>Editar nota</h1><p>Atualize a avaliação de {{ $grade->student->name }}.</p></div></div>
            <section class="teacher-panel">@include('teacher.grades._form')</section>
        </div>
    </section>
@endsection
