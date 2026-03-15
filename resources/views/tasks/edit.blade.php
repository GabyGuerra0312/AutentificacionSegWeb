@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Editar tarea #{{ $task->id }}</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Titulo</label>
                    <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $task->titulo) }}">
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripcion</label>
                    <textarea name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $task->descripcion) }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                        <option value="pendiente" @selected(old('estado', $task->estado) === 'pendiente')>Pendiente</option>
                        <option value="en progreso" @selected(old('estado', $task->estado) === 'en progreso')>En progreso</option>
                        <option value="completada" @selected(old('estado', $task->estado) === 'completada')>Completada</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver</a>
                <button class="btn btn-primary">Actualizar</button>
            </form>
        </div>
    </div>
</div>
@endsection
