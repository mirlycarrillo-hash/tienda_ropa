@extends('layouts.app')
@section('content')
<h1>➕ Nueva Prenda</h1>
<div class="card">
<form method="POST" action="/admin/prendas" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required>
        @error('nombre')<p class="error-msg">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label>Talla</label>
        <input type="text" name="talla" value="{{ old('talla') }}" required>
    </div>
    <div class="form-group">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" required>
        @error('precio')<p class="error-msg">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock') }}" required>
    </div>
    <div class="form-group">
        <label>Categoría</label>
        <select name="categoria_id" required>
            <option value="">Seleccione...</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
            @endforeach
        </select>
        @error('categoria_id')<p class="error-msg">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
        <label>Foto (jpg, jpeg, png, gif)</label>
        <input type="file" name="foto" accept="image/*">
        @error('foto')<p class="error-msg">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="/admin/prendas" class="btn btn-secondary">Cancelar</a>
</form>
</div>
@endsection