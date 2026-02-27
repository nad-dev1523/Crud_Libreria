@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-dark"><h3>Editar Libro: {{ $libro->titulo }}</h3></div>
    <div class="card-body">
        <form action="{{ route('libros.update', $libro->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="{{ $libro->titulo }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input type="text" name="autor" class="form-control" value="{{ $libro->autor }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Año</label>
                <input type="number" name="anio" class="form-control" value="{{ $libro->anio }}">
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
            <a href="{{ route('libros.index') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>
@endsection