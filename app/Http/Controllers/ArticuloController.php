<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;

class ArticuloController extends Controller
{
    public function index()
    {
        return Articulo::with('reviews')->get();
    }

    public function store(Request $req)
    {
        $req->validate([
            'titulo' => 'required',
            'costo'  => 'required|numeric'
        ]);

        return Articulo::create($req->all());
    }

    public function show(Articulo $articulo)
    {
        return $articulo->load('reviews');
    }

    public function update(Request $req, Articulo $articulo)
    {
        $articulo->update($req->all());
        return $articulo;
    }

    public function destroy(Articulo $articulo)
    {
        $articulo->delete();
        return ['mensaje' => 'Artículo eliminado'];
    }
}
