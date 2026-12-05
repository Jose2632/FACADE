<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class PerfilController extends Controller
{
    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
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

            $imagenServidor = Image::decode($imagen);

            $imagenServidor->cover(1000, 1000);

            $imagenServidor->save(public_path('perfiles').'/'.$nombreImagen);

            $usuario->imagen = $nombreImagen;
        }

        $usuario->username = $validated['username'];
        $usuario->save();

        if (isset($nombreImagen) && $imagenAnterior && $imagenAnterior !== $nombreImagen) {
            $imagenAnteriorPath = public_path('perfiles/'.$imagenAnterior);

            if (File::exists($imagenAnteriorPath)) {
                File::delete($imagenAnteriorPath);
            }
        }

        return redirect()->route('post.index', $usuario->username);
    }
}
