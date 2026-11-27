<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class LibroController extends Controller
{
    public function index()
    {
        return response()->json(Libro::orderByDesc('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'editorial' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'titulo' => ['required', 'string', 'max:255'],
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $file = $request->file('imagen');

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);

        $result = $cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => 'libros',
                'resource_type' => 'image',
            ]
        );

        $libro = Libro::create([
            'codigo' => $data['codigo'],
            'editorial' => $data['editorial'],
            'autor' => $data['autor'],
            'titulo' => $data['titulo'],
            'imagen_url' => $result['secure_url'],
            'imagen_public_id' => $result['public_id'],
        ]);

        return response()->json($libro, 201);
    }

    public function show(Libro $libro)
    {
        return response()->json($libro);
    }

    public function update(Request $request, Libro $libro)
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:255'],
            'editorial' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'titulo' => ['required', 'string', 'max:255'],
        ]);

        $libro->update($data);

        return response()->json($libro);
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();

        return response()->json([
            'message' => 'libro eliminado correctamente.',
        ]);
    }
}