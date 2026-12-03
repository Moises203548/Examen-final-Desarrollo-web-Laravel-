<?php

namespace App\Domain\Cancion\Service;

use App\Domain\Cancion\Exception\PosicionEnAlbumOcupadaException;
use App\Domain\Cancion\Model\Cancion;
use App\Domain\Cancion\Port\Out\CancionRepository;

/**
 * Regla del caso: en un mismo álbum no pueden existir dos canciones con la misma posición.
 * Servicio de dominio: usa solo el puerto de salida, nunca una base de datos concreta.
 */
final class GarantizaPosicionUnica
{
    public function __construct(private readonly CancionRepository $canciones)
    {
    }

    public function verificar(Cancion $cancion): void
    {
        if ($this->canciones->existeEnAlbumPosicion($cancion->album(), $cancion->posicionEnAlbum(), $cancion->id())) {
            throw PosicionEnAlbumOcupadaException::en($cancion->album()->valor(), $cancion->posicionEnAlbum()->valor());
        }
    }
}
