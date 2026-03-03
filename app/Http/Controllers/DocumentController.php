<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    //Para mostrar documentos de un usuario
    public function index(User $user)
    {
        $user->load('documents');
        return view('documentos', compact('user'));
    }

    //Para crear un documento
    public function create(User $user)
    {
        return view('createDocument', compact('user'));
    }

    //Para guardar un documento
    public function store(Request $request, User $user)
    {
        $document = Document::create([
            'tipo' => $request->tipo,
            'estado' => $request->estado,
        ]);

        $user->documents()->attach($document->id);
        return redirect()->route('documents.index', $user->id);
    }

    //Para editar un documento
    public function edit(User $user, Document $document)
    {
        return view('editDocument', compact('user', 'document'));
    }

    //Para actualizar un documento
    public function update(Request $request, User $user, Document $document)
    {
        $document->update([
            'tipo' => $request->tipo,
            'estado' => $request->estado,
        ]);

        return redirect()->route('documents.index', $user->id);
    }

    //Para eliminar un documento
    public function destroy(User $user, Document $document)
    {
        $user->documents()->detach($document->id);
        $document->delete();
        return back();
    }
}