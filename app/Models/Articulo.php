<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    public function reviews()
{
    return $this->hasMany(Review::class, 'articulo_id');
}

}
