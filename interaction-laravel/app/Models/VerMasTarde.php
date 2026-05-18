<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class VerMasTarde extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'ver_mas_tarde';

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
