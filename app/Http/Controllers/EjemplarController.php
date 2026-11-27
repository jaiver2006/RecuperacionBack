<?php

namespace App\Http\Controllers;

use App\Models\Ejemplar;
use Illuminate\Http\Request;

class EjemplarController extends Controller
{
    public function index()
    {
        return response()->json(Ejemplar::orderByDesc('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'localizacion' => ['required', 'string', 'max:255'],
            'id_libro' => ['required', 'integer', 'exists:libros,id'],
        ]);

        $ejemplar = Ejemplar::create($data);

        return response()->json($ejemplar, 201);
    }

    public function show(Ejemplar $ejemplar)
    {
        return response()->json($ejemplar);
    }

    public function update(Request $request, Ejemplar $ejemplar)
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'localizacion' => ['required', 'string', 'max:255'],
            'id_libro' => ['required', 'integer', 'exists:libros,id'],
        ]);

        $ejemplar->update($data);

        return response()->json($ejemplar);
    }

    public function destroy(Ejemplar $ejemplar)
    {
        $ejemplar->delete();

        return response()->json([
            'message' => 'ejemplar eliminado correctamente.',
        ]);
    }
}