<?php

namespace App\Adapters\Out\Persistence\Sql\MySql\Usuario;

use App\Domain\Usuario\Model\Usuario;
use App\Domain\Usuario\ValueObject\NombreUsuario;
use App\Domain\Usuario\ValueObject\Rol;
use App\Domain\Usuario\ValueObject\UsuarioId;

final class UsuarioPersistenceMapper
{
    public function aDominio(UsuarioEntity $fila): Usuario
    {
        return new Usuario(
            UsuarioId::de($fila->id),
            NombreUsuario::de($fila->nombre),
            $fila->clave,
            Rol::from($fila->rol),
        );
    }

    /** @return array<string, string> */
    public function aFila(Usuario $u): array
    {
        return [
            'nombre' => $u->nombre()->valor(),
            'clave' => $u->claveHash(),
            'rol' => $u->rol()->value,
        ];
    }
}
