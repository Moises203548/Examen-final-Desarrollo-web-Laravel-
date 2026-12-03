<?php

namespace App\Domain\Cancion\Port\Out;

use App\Domain\Cancion\Model\Cancion;
use App\Domain\Cancion\ValueObject\CancionId;
use App\Domain\Cancion\ValueObject\PosicionEnAlbum;
use App\Domain\Shared\ValueObject\TextoNoVacio;

/** Puerto de salida de persistencia de canciones. */
interface CancionRepository
{
    /** Inserta o actualiza según exista el id. */
    public function guardar(Cancion $cancion): void;

    public function buscarPorId(CancionId $id): ?Cancion;

    /** @return Cancion[] */
    public function listar(): array;

    public function eliminar(CancionId $id): void;

    public function existeEnAlbumPosicion(TextoNoVacio $album, PosicionEnAlbum $posicion, ?CancionId $excluir = null): bool;
}
