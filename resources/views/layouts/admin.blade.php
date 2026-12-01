<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6540a4">
    <title>@yield('title', 'Painel administrativo — EduConnect')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar" aria-label="Menu administrativo">
            <div class="admin-sidebar-header">
                <a class="brand-lockup" href="{{ route('admin.dashboard') }}">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                    <span>Edu<strong>Connect</strong></span>
                </a>
                <button class="btn-close d-lg-none" type="button" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Fechar menu"></button>
            </div>

            <div class="admin-school-label">GESTÃO ESCOLAR</div>
            <nav class="admin-nav" aria-label="Navegação do painel">
                <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i><span>Dashboard</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
                    <i class="bi bi-people" aria-hidden="true"></i><span>Alunos</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}" href="{{ route('admin.teachers.index') }}">
                    <i class="bi bi-person-workspace" aria-hidden="true"></i><span>Professores</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}" href="{{ route('admin.classes.index') }}">
                    <i class="bi bi-easel2" aria-hidden="true"></i><span>Turmas</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}" href="{{ route('admin.subjects.index') }}">
                    <i class="bi bi-journal-bookmark" aria-hidden="true"></i><span>Disciplinas</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}" href="{{ route('admin.grades.index') }}">
                    <i class="bi bi-card-checklist" aria-hidden="true"></i><span>Notas</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}" href="{{ route('admin.attendance.index') }}">
                    <i class="bi bi-calendar2-check" aria-hidden="true"></i><span>Frequência</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    <i class="bi bi-bar-chart-line" aria-hidden="true"></i><span>Relatórios</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.calendar.*') ? 'active' : '' }}" href="{{ route('admin.calendar.index') }}">
                    <i class="bi bi-calendar3" aria-hidden="true"></i><span>Calendário</span>
                </a>
                <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
                    <i class="bi bi-gear" aria-hidden="true"></i><span>Configurações</span>
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <div class="admin-user-card">
                    <span class="admin-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="admin-user-details">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->role->label() }}</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="admin-nav-link admin-logout" type="submit">
                        <i class="bi bi-box-arrow-left" aria-hidden="true"></i><span>Sair</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-soft admin-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Abrir menu">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>
                    <div>
                        <span class="admin-topbar-context">{{ $schoolName ?? 'EduConnect' }}</span>
                        <h1 class="admin-page-title">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>
                <span class="admin-year-badge"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i> {{ $academicYear ?? now()->year }}</span>
            </header>

            <main class="admin-content">
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </main>
            <footer class="admin-footer">EduConnect · Gestão escolar</footer>
        </div>
    </div>
</body>
</html>
