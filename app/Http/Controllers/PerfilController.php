<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PerfilController extends Controller
{
    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request, ImageService $images)
    {
        $request->merge(['username' => Str::slug((string) $request->input('username'))]);

        $validated = $request->validate([
            'username' => ['required', 'unique:users,username,'.auth()->id(), 'min:3', 'max:20', 'not_in:twitter,editar-perfil,facebook'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $usuario = $request->user();
        $imagenAnterior = $usuario->imagen;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');

            $nombreImagen = Str::uuid().'.'.$imagen->extension();

            $images->storeAvatar($imagen, $nombreImagen);

            $usuario->imagen = $nombreImagen;
        }

        $usuario->username = $validated['username'];
        $usuario->save();

        if (isset($nombreImagen) && $imagenAnterior && $imagenAnterior !== $nombreImagen) {
            $images->deleteAvatar($imagenAnterior);
        }

        return redirect()->route('post.index', $usuario->username);
    }
}
