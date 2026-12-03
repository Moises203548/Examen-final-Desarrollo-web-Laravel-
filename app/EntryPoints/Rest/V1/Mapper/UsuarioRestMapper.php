<?php

namespace App\EntryPoints\Rest\V1\Mapper;

use App\Application\Usuario\Command\ActualizarUsuarioCommand;
use App\Application\Usuario\Command\CrearUsuarioCommand;
use App\EntryPoints\Rest\V1\Request\ActualizarUsuarioRequest;
use App\EntryPoints\Rest\V1\Request\CrearUsuarioRequest;

final class UsuarioRestMapper
{
    public static function aCrear(CrearUsuarioRequest $r): CrearUsuarioCommand
    {
        $d = $r->validated();

        return new CrearUsuarioCommand($d['nombre'], $d['clave'], $d['rol']);
    }

    public static function aActualizar(string $id, ActualizarUsuarioRequest $r): ActualizarUsuarioCommand
    {
        $d = $r->validated();

        return new ActualizarUsuarioCommand($id, $d['nombre'] ?? null, $d['clave'] ?? null, $d['rol'] ?? null);
    }
}
