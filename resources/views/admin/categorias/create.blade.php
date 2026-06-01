@extends('layouts.app')
@section('content')
<h1>➕ Nueva Categoría</h1>
<div class="card">
<form method="POST" action="/admin/categorias">
    @csrf
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required>
        @error('nombre')<p class="error-msg">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="/admin/categorias" class="btn btn-secondary">Cancelar</a>
</form>
</div>
@endsection