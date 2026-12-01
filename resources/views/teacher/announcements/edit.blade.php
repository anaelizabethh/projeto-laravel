@extends('layouts.app')

@section('title', 'Editar aviso — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container teacher-form-container">
            <div class="teacher-page-heading"><div><span class="eyebrow">Comunicação</span><h1>Editar aviso</h1><p>Atualize o comunicado publicado para a turma.</p></div></div>
            <section class="teacher-panel">@include('teacher.announcements._form')</section>
        </div>
    </section>
@endsection
