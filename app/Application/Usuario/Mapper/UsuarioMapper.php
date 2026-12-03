<?php

namespace App\Application\Usuario\Mapper;

use App\Application\Usuario\Response\UsuarioResponse;
use App\Domain\Usuario\Model\Usuario;

final class UsuarioMapper
{
    public static function aResponse(Usuario $usuario): UsuarioResponse
    {
        return new UsuarioResponse(
            $usuario->id()->valor(),
            $usuario->nombre()->valor(),
            $usuario->rol()->value,
        );
    }
}
