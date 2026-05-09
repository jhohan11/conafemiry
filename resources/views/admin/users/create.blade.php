@extends('layouts.app')

@section('title', 'Nuevo usuario')
@section('page-title', 'Nuevo usuario')

@section('content')
    <div class="panel-card p-4">
        <h2 class="h5 fw-bold mb-3">Datos de acceso</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @include('admin.users._form')
        </form>
    </div>
@endsection
