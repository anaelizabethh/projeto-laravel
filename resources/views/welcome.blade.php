@extends('layouts.app')

@section('title', 'EduConnect — Gestão escolar conectada')

@section('content')
    <section class="hero-section" id="sobre">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7 hero-content">
                    <span class="eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Gestão escolar, mais conectada</span>
                    <h1 class="hero-title">A rotina da escola, <span>mais simples e integrada.</span></h1>
                    <p class="hero-copy">EduConnect é o ponto de partida para aproximar pessoas, organizar processos e dar mais clareza à gestão escolar — em um só lugar.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary btn-lg" href="{{ auth()->check() ? route(auth()->user()->role->dashboardRoute()) : route('register') }}">
                            {{ auth()->check() ? 'Acessar meu painel' : 'Começar agora' }} <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                        </a>
                        <a class="btn btn-soft btn-lg" href="#recursos"><i class="bi bi-grid me-2" aria-hidden="true"></i> Conhecer a plataforma</a>
                    </div>
                    <p class="hero-note"><i class="bi bi-shield-check" aria-hidden="true"></i> Um espaço pensado para a comunidade escolar.</p>
                </div>
                <div class="col-lg-5 hero-art" aria-label="Ilustração de uma escola conectada">
                    <div class="orbit-scene" aria-hidden="true">
                        <div class="orbit-ring"></div>
                        <div class="orbit-center"><i class="bi bi-mortarboard-fill"></i></div>
                        <div class="orbit-node node-one"><i class="bi bi-people-fill"></i></div>
                        <div class="orbit-node node-two"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <div class="orbit-node node-three"><i class="bi bi-chat-dots-fill"></i></div>
                        <div class="orbit-node node-four"><i class="bi bi-calendar2-check-fill"></i></div>
                        <div class="orbit-caption"><i class="bi bi-stars"></i> Uma escola, muitas conexões</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space" id="recursos">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow"><i class="bi bi-compass" aria-hidden="true"></i> Feito para a comunidade escolar</span>
                <h2>Mais clareza para cuidar do que importa</h2>
                <p>Uma base digital para aproximar a gestão, o trabalho pedagógico e a comunicação do dia a dia.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-md-6 col-lg-4">
                    <article class="feature-card">
                        <span class="feature-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                        <h3>Comunidade conectada</h3>
                        <p>Um ponto de encontro para quem faz parte da vida escolar, com acesso organizado por conta.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4">
                    <article class="feature-card">
                        <span class="feature-icon"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
                        <h3>Organização acadêmica</h3>
                        <p>Uma estrutura preparada para apoiar a organização de turmas e rotinas pedagógicas.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4">
                    <article class="feature-card">
                        <span class="feature-icon"><i class="bi bi-chat-square-text" aria-hidden="true"></i></span>
                        <h3>Comunicação mais clara</h3>
                        <p>Um começo para reunir informações importantes e facilitar a comunicação da escola.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="cta-panel d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                <div>
                    <h2>Uma gestão escolar com mais conexão começa aqui.</h2>
                    <p>Crie sua conta e conheça o espaço inicial do EduConnect.</p>
                </div>
                <a class="btn btn-lg flex-shrink-0" href="{{ auth()->check() ? route(auth()->user()->role->dashboardRoute()) : route('register') }}">
                    {{ auth()->check() ? 'Acessar meu painel' : 'Criar minha conta' }} <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
