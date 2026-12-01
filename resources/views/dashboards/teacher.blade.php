@extends('layouts.app')

@section('title', 'Painel do professor — EduConnect')

@section('content')
    <section class="section-space">
        <div class="container">
            <span class="eyebrow"><i class="bi bi-person-workspace" aria-hidden="true"></i> Área do professor</span>
            <h1 class="mt-3 mb-2">Olá, {{ auth()->user()->name }}</h1>
            <p class="text-secondary">Este é o seu espaço no EduConnect. As ferramentas pedagógicas serão disponibilizadas aqui.</p>
        </div>
    </section>
@endsection
