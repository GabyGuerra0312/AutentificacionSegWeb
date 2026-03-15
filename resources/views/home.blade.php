@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">Panel principal</div>

                <div class="card-body">
                    <h5 class="mb-3">Hola, {{ auth()->user()->name }}</h5>
                    <p class="mb-1"><strong>Total de tareas registradas:</strong> {{ $totalTasks }}</p>
                    <p class="mb-4"><strong>Rol actual:</strong> {{ auth()->user()->getRoleNames()->implode(', ') }}</p>

                    <a href="{{ route('tasks.index') }}" class="btn btn-primary">Ir al modulo de tareas</a>
                    @role('Administrador')
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Ver usuarios</a>
                    @endrole
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
