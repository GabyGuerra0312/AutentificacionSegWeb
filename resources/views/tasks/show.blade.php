@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Detalle de tarea</h3>

    <div class="card">
        <div class="card-body">
            <p class="mb-2"><strong>ID:</strong> {{ $task->id }}</p>
            <p class="mb-2"><strong>Titulo:</strong> {{ $task->titulo }}</p>
            <p class="mb-2"><strong>Estado:</strong> {{ ucfirst($task->estado) }}</p>
            <p class="mb-2"><strong>Descripcion:</strong></p>
            <div class="border rounded p-3 bg-light">
                {{ $task->descripcion ?: 'Sin descripcion' }}
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver</a>
        @role('Administrador|Editor')
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Editar</a>
        @endrole
    </div>
</div>
@endsection
