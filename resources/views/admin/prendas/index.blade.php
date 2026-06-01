@extends('layouts.app')
@section('content')
<h1>👕 Prendas</h1>
<a href="/admin/prendas/create" class="btn btn-primary">+ Nueva Prenda</a>
<table>
    <tr><th>Foto</th><th>Nombre</th><th>Talla</th><th>Precio</th><th>Stock</th><th>Categoría</th><th>Acciones</th></tr>
    @foreach($prendas as $prenda)
    <tr>
        <td>
            @if($prenda->foto)
                <img src="{{ asset('storage/'.$prenda->foto) }}" width="60" style="border-radius:6px;border:1px solid #ff2d78;">
            @else
                <span style="color:#555;">Sin foto</span>
            @endif
        </td>
        <td>{{ $prenda->nombre }}</td>
        <td>{{ $prenda->talla }}</td>
        <td>S/ {{ number_format($prenda->precio, 2) }}</td>
        <td>{{ $prenda->stock }}</td>
        <td>{{ $prenda->categoria->nombre }}</td>
        <td>
            <a href="/admin/prendas/{{ $prenda->id }}" class="btn btn-secondary">Ver</a>
            <a href="/admin/prendas/{{ $prenda->id }}/edit" class="btn btn-secondary">Editar</a>
            <form action="/admin/prendas/{{ $prenda->id }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection