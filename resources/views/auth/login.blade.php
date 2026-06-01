@extends('layouts.app')
@section('content')
<div style="max-width:420px;margin:80px auto;">
<div class="card">
    <h1 style="text-align:center;">🔐 Iniciar Sesión</h1>
    @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif
    <form method="POST" action="/login">
        @csrf
        <div class="form-group">
            <label>Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<p class="error-msg">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;font-size:1rem;">Ingresar</button>
    </form>
</div>
</div>
@endsection