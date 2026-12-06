<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ImagenController extends Controller
{
    public function store(Request $request, ImageService $images)
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $imagen = $request->file('file');

        $nombreImagen = Str::uuid().'.'.$imagen->extension();

        $images->storePostImage($imagen, $nombreImagen);

        return response()->json(['imagen' => $nombreImagen]);
    }
}
