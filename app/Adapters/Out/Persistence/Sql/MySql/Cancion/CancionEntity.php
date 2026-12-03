<?php

namespace App\Adapters\Out\Persistence\Sql\MySql\Cancion;

use Illuminate\Database\Eloquent\Model;

/** Fila de la tabla `canciones` (DTO de persistencia). */
class CancionEntity extends Model
{
    protected $table = 'canciones';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];
    protected $casts = [
        'duracion_segundos' => 'integer',
        'posicion_en_album' => 'integer',
        'fecha_lanzamiento' => 'date:Y-m-d',
    ];
}
