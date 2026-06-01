<?php

namespace App\Http\Controllers;

use App\Models\Prenda;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session('carrito', []);
        $total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito));
        return view('usuario.carrito', compact('carrito', 'total'));
    }

    public function agregar(Request $request, Prenda $prenda)
    {
        $cantidad = max(1, (int) $request->input('cantidad', 1));
        $carrito  = session('carrito', []);
        $id       = $prenda->id;

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] += $cantidad;
        } else {
            $carrito[$id] = [
                'nombre'   => $prenda->nombre,
                'precio'   => $prenda->precio,
                'foto'     => $prenda->foto,
                'cantidad' => $cantidad,
            ];
        }

        session(['carrito' => $carrito]);
        return back()->with('success', '✔ Prenda agregada al carrito.');
    }

    public function actualizar(Request $request, $id)  // ← MÉTODO NUEVO
    {
        $carrito = session('carrito', []);
        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] = max(1, (int) $request->input('cantidad', 1));
            session(['carrito' => $carrito]);
        }
        return back()->with('success', 'Cantidad actualizada.');
    }

    public function eliminar($id)
    {
        $carrito = session('carrito', []);
        unset($carrito[$id]);
        session(['carrito' => $carrito]);
        return back()->with('success', 'Ítem eliminado del carrito.');
    }

    public function vaciar()
    {
        session()->forget('carrito');
        return redirect('/catalogo')->with('success', 'Carrito vaciado.');
    }
}