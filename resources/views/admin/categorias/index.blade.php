@extends('layouts.app')
@section('content')
<h1>📂 Categorías</h1>
<a href="/admin/categorias/create" class="btn btn-primary">+ Nueva Categoría</a>
<table>
    <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>
    @foreach($categorias as $cat)
    <tr>
        <td>{{ $cat->id }}</td>
        <td>{{ $cat->nombre }}</td>
        <td>{{ $cat->descripcion }}</td>
        <td>
            <a href="/admin/categorias/{{ $cat->id }}/edit" class="btn btn-secondary">Editar</a>
            <form action="/admin/categorias/{{ $cat->id }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar esta categoría?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection