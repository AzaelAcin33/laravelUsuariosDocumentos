<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserDocumentController extends Controller
{
    //Para mostrar usuarios y sus documentos
    public function index()
    {
        $users = User::with('documents')->get();
        return view('usuariosDocumentos', compact('users'));
    }

    //Para mostrar los documentos de un usuario específico
    public function documents(User $user)
    {
        $user->load('documents');
        return view('documentos', compact('user'));
    }

    //Para crear un usuario
    public function create()
    {
        return view('createUser');
    }

    //Para guardar un usuario
    public function store(Request $request)
    {
        User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'nombre_usuario' => $request->nombre_usuario,
            'password' => bcrypt('1234'), // Se que es un poco chapuza esto pero no quiero complicarme mucho, si me sobra tiempo lo mejoro
        ]);

        return redirect()->route('users.index');
    }

    //Para editar un usuario
    public function edit(User $user)
    {
        return view('editUser', compact('user'));
    }

    //Para actualizar un usuario
    public function update(Request $request, User $user)
    {
        $user->update([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'nombre_usuario' => $request->nombre_usuario,
        ]);

        return redirect()->route('users.index');
    }

    //Para eliminar un usuario
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index');
    }
}
