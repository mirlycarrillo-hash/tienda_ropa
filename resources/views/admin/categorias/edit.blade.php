@extends('layouts.app')
@section('content')
<h1>✏️ Editar Categoría</h1>
<div class="card">
<form method="POST" action="/admin/categorias/{{ $categoria->id }}">
    @csrf @method('PUT')
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required>
        @error('nombre')<p class="error-msg">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" rows="3">{{ old('descripcion', $categoria->descripcion) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="/admin/categorias" class="btn btn-secondary">Cancelar</a>
</form>
</div>
@endsection