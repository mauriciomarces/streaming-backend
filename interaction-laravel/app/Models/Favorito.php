<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Favorito extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'favoritos';

    protected $fillable = [
        'id_perfil',
        'id_contenido',
        'titulo',
        'tipo',
        'poster_color',
        'poster_inicial',
        'calificacion',
        'imagen_url',
        'trailer_url'
    ];
}
