<?php

namespace App\Adapters\Out\Persistence\Sql\MySql\Usuario;

use Illuminate\Database\Eloquent\Model;

/** Fila de la tabla `usuarios` (DTO de persistencia). No se usa fuera del adaptador. */
class UsuarioEntity extends Model
{
    protected $table = 'usuarios';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];
}
