@extends('layouts.app')

@section('title', 'Criar conta — EduConnect')

@section('content')
    <section class="auth-page">
        <div class="auth-card auth-card-wide">
            <a class="auth-back" href="{{ route('home') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar ao início</a>
            <div class="auth-heading">
                <span class="eyebrow"><i class="bi bi-person-plus" aria-hidden="true"></i> Faça parte</span>
                <h1 class="mt-3">Crie sua conta</h1>
                <p>Crie seu acesso de aluno para explorar o espaço do EduConnect.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger validation-summary" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Nome completo</label>
                    <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Como podemos chamar você?" autocomplete="name" maxlength="120" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@escola.com.br" autocomplete="email" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label" for="password">Senha</label>
                        <div class="input-group">
                            <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Mínimo de 8 caracteres" autocomplete="new-password" required>
                            <button class="btn" type="button" data-password-toggle="password" aria-label="Mostrar senha"><i class="bi bi-eye" aria-hidden="true"></i></button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="password_confirmation">Confirmar senha</label>
                        <input class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" type="password" placeholder="Repita sua senha" autocomplete="new-password" required>
                        @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Criar conta <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></button>
            </form>

            <div class="auth-divider"></div>
            <p class="auth-switch mb-0">Já tem uma conta? <a href="{{ route('login') }}">Entrar</a></p>
        </div>
    </section>
@endsection
