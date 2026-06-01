<?php

namespace App\Http\Controllers;

use App\Models\Prenda;
use App\Models\Categoria;
use Illuminate\Http\Request;

class PrendaController extends Controller
{
    public function index()
    {
        $prendas = Prenda::with('categoria')->get();
        return view('admin.prendas.index', compact('prendas'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.prendas.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|min:2|max:100',
            'talla'        => 'required',
            'precio'       => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data = $request->only('nombre','talla','precio','stock','categoria_id');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('prendas', 'public');
        }

        Prenda::create($data);
        return redirect('/admin/prendas')->with('success', 'Prenda creada correctamente.');
    }

    public function show(Prenda $prenda)
    {
        return view('admin.prendas.show', compact('prenda'));
    }

    public function edit(Prenda $prenda)
    {
        $categorias = Categoria::all();
        return view('admin.prendas.edit', compact('prenda', 'categorias'));
    }

    public function update(Request $request, Prenda $prenda)
    {
        $request->validate([
            'nombre'       => 'required|min:2|max:100',
            'talla'        => 'required',
            'precio'       => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data = $request->only('nombre','talla','precio','stock','categoria_id');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('prendas', 'public');
        }

        $prenda->update($data);
        return redirect('/admin/prendas')->with('success', 'Prenda actualizada.');
    }

    public function destroy(Prenda $prenda)
    {
        $prenda->delete();
        return redirect('/admin/prendas')->with('success', 'Prenda eliminada.');
    }
}