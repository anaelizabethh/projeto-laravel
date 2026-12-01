@extends('layouts.admin')

@section('title', 'Novo evento — EduConnect')
@section('page-title', 'Novo evento escolar')

@section('content')
    <div class="admin-section-heading"><div><h2>Adicionar evento</h2><p>Informe os detalhes que serão exibidos no calendário escolar.</p></div></div>
    <section class="admin-form-card">@include('admin.calendar._form', ['event' => null])</section>
@endsection
