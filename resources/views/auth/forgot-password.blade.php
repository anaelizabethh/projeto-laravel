@extends('layouts.app')

@section('title', 'Recuperar senha — EduConnect')

@section('content')
    <section class="auth-page">
        <div class="auth-card">
            <a class="auth-back" href="{{ route('login') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar para entrar</a>
            <div class="auth-heading">
                <span class="eyebrow"><i class="bi bi-key" aria-hidden="true"></i> Recuperação de acesso</span>
                <h1 class="mt-3">Esqueceu sua senha?</h1>
                <p>Informe seu e-mail e enviaremos as instruções para redefinir sua senha, se houver uma conta associada.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success" role="status">Se o endereço informado estiver cadastrado, você receberá um link para redefinir sua senha.</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger validation-summary" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="email">E-mail cadastrado</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@escola.com.br" autocomplete="email" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary w-100" type="submit">Enviar link de recuperação <i class="bi bi-send ms-1" aria-hidden="true"></i></button>
            </form>
        </div>
    </section>
@endsection
