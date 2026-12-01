@extends('layouts.admin')

@section('title', 'Criar turma — EduConnect')
@section('page-title', 'Nova turma')

@section('content')
    <div class="admin-section-heading"><div><h2>Criar turma</h2><p>Defina o ano letivo e as associações iniciais.</p></div></div>
    <section class="admin-form-card">
        @include('admin.classes._form')
    </section>
@endsection
