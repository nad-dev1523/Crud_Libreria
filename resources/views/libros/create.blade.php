@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white"><h3>Registrar Nuevo Libro</h3></div>
    <div class="card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form action="{{ route('libros.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="{{ old('titulo') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input type="text" name="autor" class="form-control" value="{{ old('autor') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Año de Publicación</label>
                <input type="number" name="anio" class="form-control" value="{{ old('anio') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Resumen</label>
                <textarea name="resumen" class="form-control">{{ old('resumen') }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Guardar Libro</button>
            <a href="{{ route('libros.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection