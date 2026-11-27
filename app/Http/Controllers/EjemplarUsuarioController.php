<?php

namespace App\Http\Controllers;

use App\Models\EjemplarUsuario;
use Illuminate\Http\Request;

class EjemplarUsuarioController extends Controller
{
    public function index()
    {
        return response()->json(EjemplarUsuario::orderByDesc('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
            'ejemplar_id' => ['required', 'integer', 'exists:ejemplares,id'],
            'fecha' => ['required', 'date'],
        ]);

        $ejemplarUsuario = EjemplarUsuario::create($data);

        return response()->json($ejemplarUsuario, 201);
    }

    public function show(EjemplarUsuario $ejemplarUsuario)
    {
        return response()->json($ejemplarUsuario);
    }

    public function update(Request $request, EjemplarUsuario $ejemplarUsuario)
    {
        $data = $request->validate([
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
            'ejemplar_id' => ['required', 'integer', 'exists:ejemplares,id'],
            'fecha' => ['required', 'date'],
        ]);

        $ejemplarUsuario->update($data);

        return response()->json($ejemplarUsuario);
    }

    public function destroy(EjemplarUsuario $ejemplarUsuario)
    {
        $ejemplarUsuario->delete();

        return response()->json([
            'message' => 'ejemplar-usuario eliminado correctamente.',
        ]);
    }
}