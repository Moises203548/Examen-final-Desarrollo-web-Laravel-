<?php

namespace App\EntryPoints\Rest\V1\Mapper;

use App\Application\Cancion\Command\ActualizarCancionCommand;
use App\Application\Cancion\Command\CrearCancionCommand;
use App\EntryPoints\Rest\V1\Request\GuardarCancionRequest;

final class CancionRestMapper
{
    public static function aCrear(GuardarCancionRequest $r): CrearCancionCommand
    {
        $d = $r->validated();

        return new CrearCancionCommand(
            $d['nombre'],
            $d['ritmo'],
            (int) $d['duracion'],
            $d['album'],
            (int) $d['posicionEnAlbum'],
            $d['banda'],
            $d['interprete'],
            $d['autor'],
            $d['fechaLanzamiento'],
        );
    }

    public static function aActualizar(string $id, GuardarCancionRequest $r): ActualizarCancionCommand
    {
        return new ActualizarCancionCommand($id, self::aCrear($r));
    }
}
