<?php

namespace App\Adapters\Out\Persistence\Sql\MySql\Cancion;

use App\Domain\Cancion\Constants\CancionConstants as K;
use App\Domain\Cancion\Model\Cancion;
use App\Domain\Cancion\ValueObject\CancionId;
use App\Domain\Cancion\ValueObject\Duracion;
use App\Domain\Cancion\ValueObject\FechaLanzamiento;
use App\Domain\Cancion\ValueObject\PosicionEnAlbum;
use App\Domain\Shared\ValueObject\TextoNoVacio;

final class CancionPersistenceMapper
{
    public function aDominio(CancionEntity $f): Cancion
    {
        return new Cancion(
            CancionId::de($f->id),
            TextoNoVacio::de($f->nombre, 'nombre', K::TEXTO_MAX),
            TextoNoVacio::de($f->ritmo, 'ritmo', K::RITMO_MAX),
            Duracion::enSegundos($f->duracion_segundos),
            TextoNoVacio::de($f->album, 'album', K::TEXTO_MAX),
            PosicionEnAlbum::de($f->posicion_en_album),
            TextoNoVacio::de($f->banda, 'banda', K::TEXTO_MAX),
            TextoNoVacio::de($f->interprete, 'interprete', K::TEXTO_MAX),
            TextoNoVacio::de($f->autor, 'autor', K::TEXTO_MAX),
            FechaLanzamiento::de($f->fecha_lanzamiento->format(K::FORMATO_FECHA)),
        );
    }

    /** @return array<string, mixed> */
    public function aFila(Cancion $c): array
    {
        return [
            'nombre' => $c->nombre()->valor(),
            'ritmo' => $c->ritmo()->valor(),
            'duracion_segundos' => $c->duracion()->segundos(),
            'album' => $c->album()->valor(),
            'posicion_en_album' => $c->posicionEnAlbum()->valor(),
            'banda' => $c->banda()->valor(),
            'interprete' => $c->interprete()->valor(),
            'autor' => $c->autor()->valor(),
            'fecha_lanzamiento' => $c->fechaLanzamiento()->formato(),
        ];
    }
}
