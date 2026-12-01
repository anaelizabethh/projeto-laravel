<nav class="teacher-navigation" aria-label="Navegação do professor">
    <div class="container d-flex flex-wrap gap-2">
        <a class="teacher-nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">
            <i class="bi bi-grid-1x2" aria-hidden="true"></i> Painel
        </a>
        <a class="teacher-nav-link {{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}" href="{{ route('teacher.classes.index') }}">
            <i class="bi bi-easel2" aria-hidden="true"></i> Turmas
        </a>
        <a class="teacher-nav-link {{ request()->routeIs('teacher.grades.*') ? 'active' : '' }}" href="{{ route('teacher.grades.index') }}">
            <i class="bi bi-card-checklist" aria-hidden="true"></i> Avaliações
        </a>
        <a class="teacher-nav-link {{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}" href="{{ route('teacher.attendance.index') }}">
            <i class="bi bi-calendar2-check" aria-hidden="true"></i> Frequência
        </a>
        <a class="teacher-nav-link {{ request()->routeIs('teacher.announcements.*') ? 'active' : '' }}" href="{{ route('teacher.announcements.index') }}">
            <i class="bi bi-megaphone" aria-hidden="true"></i> Avisos
        </a>
    </div>
</nav>
