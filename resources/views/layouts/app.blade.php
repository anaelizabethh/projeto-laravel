<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6540a4">
    <meta name="description" content="EduConnect: uma base simples e conectada para a gestão escolar.">
    <title>@yield('title', 'EduConnect — Gestão escolar conectada')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Navegação principal">
            <div class="container">
                <a class="brand-lockup" href="{{ route('home') }}" aria-label="EduConnect, página inicial">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                    <span>Edu<strong>Connect</strong></span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Abrir menu">
                    <i class="bi bi-list fs-2"></i>
                </button>

                <div class="collapse navbar-collapse" id="mainNavigation">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#recursos">Recursos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#sobre">Sobre o EduConnect</a></li>
                    </ul>
                    <div class="navbar-actions d-flex align-items-center gap-2">
                        @auth
                            <span class="small text-secondary me-lg-2">Olá, {{ auth()->user()->name }}</span>
                            <a class="btn btn-soft" href="{{ route(auth()->user()->role->dashboardRoute()) }}">Meu painel</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-soft" type="submit"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> Sair</button>
                            </form>
                        @else
                            <a class="btn btn-link text-decoration-none fw-semibold" href="{{ route('login') }}">Entrar</a>
                            <a class="btn btn-primary" href="{{ route('register') }}">Criar conta <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i></a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    @auth
        @if (auth()->user()->role->value === 'teacher')
            @include('teacher._navigation')
        @endif
    @endauth

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-row d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <a class="brand-lockup" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                    <span>Edu<strong>Connect</strong></span>
                </a>
                <p class="footer-copy my-0">Gestão escolar com mais conexão e clareza.</p>
                <span class="footer-copy">© {{ date('Y') }} EduConnect</span>
            </div>
        </div>
    </footer>
</body>
</html>
