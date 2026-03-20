<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\sucursal;

class AdminController extends Controller
{
    public function index()
    {
        $sucursal=sucursal::all();
        $usuarios = User::all();
        return view('administrador.usuarios', compact('sucursal', 'usuarios'));
    }
    public function save(Request $request)
    {
        $nuevoUsuario = new User();
        $nuevoUsuario->name = $request->name;
        $nuevoUsuario->email = $request->email;
        $nuevoUsuario->password = bcrypt($request->password);
        $nuevoUsuario->role = $request->role;
        $nuevoUsuario->sucursal_id = $request->sucursal_id;
        $nuevoUsuario->save();
        return redirect()->route('admin.usuarios')->with('success', 'Usuario creado exitosamente');
    }
}
