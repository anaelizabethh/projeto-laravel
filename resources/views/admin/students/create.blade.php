@extends('layouts.admin')

@section('title', 'Cadastrar aluno — EduConnect')
@section('page-title', 'Novo aluno')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Cadastrar aluno</h2><p>Preencha os dados da conta e da matrícula.</p></div>
    </div>
    <section class="admin-form-card">
        @include('admin.students._form', ['student' => null])
    </section>
@endsection
