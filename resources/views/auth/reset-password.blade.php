@extends('layouts.app')

@section('title', 'Redefinir senha — EduConnect')

@section('content')
    <section class="auth-page">
        <div class="auth-card">
            <a class="auth-back" href="{{ route('login') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar para entrar</a>
            <div class="auth-heading">
                <span class="eyebrow"><i class="bi bi-shield-lock" aria-hidden="true"></i> Nova senha</span>
                <h1 class="mt-3">Redefina sua senha</h1>
                <p>Escolha uma nova senha para voltar a acessar sua conta.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger validation-summary" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Nova senha</label>
                    <div class="input-group">
                        <input class="form-control" id="password" name="password" type="password" placeholder="Mínimo de 8 caracteres" autocomplete="new-password" required>
                        <button class="btn" type="button" data-password-toggle="password" aria-label="Mostrar senha"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Confirmar nova senha</label>
                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Salvar nova senha <i class="bi bi-check2 ms-1" aria-hidden="true"></i></button>
            </form>
        </div>
    </section>
@endsection
