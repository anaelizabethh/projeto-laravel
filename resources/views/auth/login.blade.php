@extends('layouts.app')

@section('title', 'Entrar — EduConnect')

@section('content')
    <section class="auth-page">
        <div class="auth-card">
            <a class="auth-back" href="{{ route('home') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar ao início</a>
            <div class="auth-heading">
                <span class="eyebrow"><i class="bi bi-person-check" aria-hidden="true"></i> Acesse sua conta</span>
                <h1 class="mt-3">Boas-vindas de volta</h1>
                <p>Entre para continuar no EduConnect.</p>
            </div>

            @if (session('status') === 'passwords.reset')
                <div class="alert alert-success" role="status">Senha atualizada. Entre com sua nova senha.</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger validation-summary" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@escola.com.br" autocomplete="email" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label" for="password">Senha</label>
                        <a class="auth-inline-link small mb-2" href="{{ route('password.request') }}">Esqueceu a senha?</a>
                    </div>
                    <div class="input-group">
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Sua senha" autocomplete="current-password" required>
                        <button class="btn" type="button" data-password-toggle="password" aria-label="Mostrar senha"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                    <label class="form-check-label small text-secondary" for="remember">Manter conectado</label>
                </div>
                <button class="btn btn-primary w-100" type="submit">Entrar <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></button>
            </form>

            <div class="auth-divider"></div>
            <p class="auth-switch mb-0">Ainda não tem uma conta? <a href="{{ route('register') }}">Criar cadastro</a></p>
        </div>
    </section>
@endsection
