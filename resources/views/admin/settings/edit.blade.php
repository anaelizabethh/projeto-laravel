@extends('layouts.admin')

@section('title', 'Configurações — EduConnect')
@section('page-title', 'Configurações')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Configurações da escola</h2><p>Defina a identificação e o ano letivo usado nos indicadores.</p></div>
    </div>
    <section class="admin-form-card">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="school_name">Nome da escola <span class="text-secondary fw-normal">(opcional)</span></label>
                <input class="form-control @error('school_name') is-invalid @enderror" id="school_name" name="school_name" value="{{ old('school_name', $settings->school_name) }}" maxlength="160">
                @error('school_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label" for="academic_year">Ano letivo atual</label>
                <input class="form-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" type="number" min="2000" max="2100" value="{{ old('academic_year', $settings->academic_year) }}" required>
                @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Este ano determina as turmas, notas, frequência e gráficos exibidos no dashboard.</div>
            </div>
            <button class="btn btn-primary" type="submit">Salvar configurações</button>
        </form>
    </section>
@endsection
