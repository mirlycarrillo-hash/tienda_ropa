<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|min:2|max:100',
            'descripcion' => 'nullable|max:500',
        ]);
        Categoria::create($request->only('nombre', 'descripcion'));
        return redirect('/admin/categorias')->with('success', 'Categoría creada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre'      => 'required|min:2|max:100',
            'descripcion' => 'nullable|max:500',
        ]);
        $categoria->update($request->only('nombre', 'descripcion'));
        return redirect('/admin/categorias')->with('success', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect('/admin/categorias')->with('success', 'Categoría eliminada.');
    }
}