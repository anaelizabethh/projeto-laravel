@extends('layouts.admin')

@section('title', 'Cadastrar professor — EduConnect')
@section('page-title', 'Novo professor')

@section('content')
    <div class="admin-section-heading">
        <div><h2>Cadastrar professor</h2><p>O professor receberá um link para definir a própria senha.</p></div>
    </div>
    <section class="admin-form-card">
        @include('admin.teachers._form', ['teacher' => null])
    </section>
@endsection
