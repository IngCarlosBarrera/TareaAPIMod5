<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Articulo;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function agregar(Request $req, Articulo $articulo)
    {
        $req->validate([
            'puntuacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string'
        ]);

        return Review::create([
            'articulo_id' => $articulo->id,
            'usuario_id'  => $req->user()->id,
            'puntuacion'  => $req->puntuacion,
            'comentario'  => $req->comentario
        ]);
    }

    public function mejorPuntuado()
    {
        $mejor = Articulo::withAvg('reviews', 'puntuacion')
            ->orderByDesc('reviews_avg_puntuacion')
            ->first();

        return $mejor;
    }
}
