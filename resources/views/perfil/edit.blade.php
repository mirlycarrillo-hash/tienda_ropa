@extends('layouts.app')
@section('content')
<h1>👤 Mi Perfil</h1>
<div class="card">
    <h2>Actualizar Nombre</h2>
    <form method="POST" action="/perfil/nombre">
        @csrf
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<p class="error-msg">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary">Actualizar Nombre</button>
    </form>
</div>
<div class="card" style="margin-top:25px;">
    <h2>Cambiar Contraseña</h2>
    <form method="POST" action="/perfil/password">
        @csrf
        <div class="form-group">
            <label>Contraseña actual</label>
            <input type="password" name="password_actual" required>
        </div>
        <div class="form-group">
            <label>Nueva contraseña (mínimo 8 caracteres)</label>
            <input type="password" name="password_nuevo" required>
            @error('password_nuevo')<p class="error-msg">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
            <label>Confirmar nueva contraseña</label>
            <input type="password" name="password_nuevo_confirmation" required>
        </div>
        <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
    </form>
</div>
@endsection