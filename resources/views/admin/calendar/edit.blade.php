@extends('layouts.admin')

@section('title', 'Editar evento — EduConnect')
@section('page-title', 'Editar evento escolar')

@section('content')
    <div class="admin-section-heading"><div><h2>{{ $event->title }}</h2><p>Atualize as informações do evento.</p></div></div>
    <section class="admin-form-card">@include('admin.calendar._form')</section>
@endsection
