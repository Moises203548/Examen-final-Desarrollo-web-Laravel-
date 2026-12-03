<?php

namespace App\Application\Cancion\Mapper;

use App\Application\Cancion\Command\CrearCancionCommand;
use App\Application\Cancion\Response\CancionResponse;
use App\Domain\Cancion\Constants\CancionConstants as K;
use App\Domain\Cancion\Model\Cancion;
use App\Domain\Cancion\ValueObject\CancionId;
use App\Domain\Cancion\ValueObject\Duracion;
use App\Domain\Cancion\ValueObject\FechaLanzamiento;
use App\Domain\Cancion\ValueObject\PosicionEnAlbum;
use App\Domain\Shared\ValueObject\TextoNoVacio;

final class CancionMapper
{
    /** Construye la entidad validando cada dato con sus objetos de valor. Sin $id genera uno nuevo. */
    public static function aDominio(CrearCancionCommand $d, ?CancionId $id = null): Cancion
    {
        return new Cancion(
            $id ?? CancionId::generar(),
            TextoNoVacio::de($d->nombre, 'nombre', K::TEXTO_MAX),
            TextoNoVacio::de($d->ritmo, 'ritmo', K::RITMO_MAX),
            Duracion::enSegundos($d->duracion),
            TextoNoVacio::de($d->album, 'album', K::TEXTO_MAX),
            PosicionEnAlbum::de($d->posicionEnAlbum),
            TextoNoVacio::de($d->banda, 'banda', K::TEXTO_MAX),
            TextoNoVacio::de($d->interprete, 'interprete', K::TEXTO_MAX),
            TextoNoVacio::de($d->autor, 'autor', K::TEXTO_MAX),
            FechaLanzamiento::de($d->fechaLanzamiento),
        );
    }

    public static function aResponse(Cancion $c): CancionResponse
    {
        return new CancionResponse(
            $c->id()->valor(),
            $c->nombre()->valor(),
            $c->ritmo()->valor(),
            $c->duracion()->segundos(),
            $c->album()->valor(),
            $c->posicionEnAlbum()->valor(),
            $c->banda()->valor(),
            $c->interprete()->valor(),
            $c->autor()->valor(),
            $c->fechaLanzamiento()->formato(),
        );
    }
}
