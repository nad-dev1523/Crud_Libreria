<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    // Solo estos campos pueden ser llenados con muchos muchos 
    protected $fillable = ['titulo', 'autor', 'anio', 'resumen'];
}