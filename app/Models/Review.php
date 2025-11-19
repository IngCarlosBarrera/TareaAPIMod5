<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function articulo()
{
    return $this->belongsTo(Articulo::class);
}

public function usuario()
{
    return $this->belongsTo(User::class, 'usuario_id');
}

}
