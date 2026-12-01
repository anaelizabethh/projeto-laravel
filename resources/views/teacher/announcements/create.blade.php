@extends('layouts.app')

@section('title', 'Publicar aviso — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container teacher-form-container">
            <div class="teacher-page-heading"><div><span class="eyebrow">Comunicação</span><h1>Novo aviso</h1><p>O aviso será publicado para todos os alunos da turma selecionada.</p></div></div>
            <section class="teacher-panel">@include('teacher.announcements._form', ['announcement' => null])</section>
        </div>
    </section>
@endsection
