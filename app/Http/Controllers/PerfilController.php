<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function edit()
    {
        $user = User::find(session('usuario_id'));
        return view('perfil.edit', compact('user'));
    }

    public function updateNombre(Request $request)
    {
        $request->validate(['name' => 'required|min:2|max:100']);
        $user = User::find(session('usuario_id'));
        $user->update(['name' => $request->name]);
        session(['usuario_nombre' => $request->name]);
        return back()->with('success', 'Nombre actualizado correctamente.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_actual' => 'required',
            'password_nuevo'  => 'required|min:8|confirmed',
        ]);

        $user = User::find(session('usuario_id'));
        if (!Hash::check($request->password_actual, $user->password)) {
            return back()->with('error', 'La contraseña actual es incorrecta.');
        }

        $user->update(['password' => Hash::make($request->password_nuevo)]);
        return back()->with('success', 'Contraseña cambiada correctamente.');
    }
}