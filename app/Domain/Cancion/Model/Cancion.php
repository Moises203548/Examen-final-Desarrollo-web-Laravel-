<?php

namespace App\Domain\Cancion\Model;

use App\Domain\Cancion\ValueObject\CancionId;
use App\Domain\Cancion\ValueObject\Duracion;
use App\Domain\Cancion\ValueObject\FechaLanzamiento;
use App\Domain\Cancion\ValueObject\PosicionEnAlbum;
use App\Domain\Shared\ValueObject\TextoNoVacio;

/** Entidad principal del ejercicio 20. Sus invariantes viven en los objetos de valor. */
final class Cancion
{
    public function __construct(
        private readonly CancionId $id,
        private readonly TextoNoVacio $nombre,
        private readonly TextoNoVacio $ritmo,
        private readonly Duracion $duracion,
        private readonly TextoNoVacio $album,
        private readonly PosicionEnAlbum $posicionEnAlbum,
        private readonly TextoNoVacio $banda,
        private readonly TextoNoVacio $interprete,
        private readonly TextoNoVacio $autor,
        private readonly FechaLanzamiento $fechaLanzamiento,
    ) {
    }

    public function id(): CancionId { return $this->id; }
    public function nombre(): TextoNoVacio { return $this->nombre; }
    public function ritmo(): TextoNoVacio { return $this->ritmo; }
    public function duracion(): Duracion { return $this->duracion; }
    public function album(): TextoNoVacio { return $this->album; }
    public function posicionEnAlbum(): PosicionEnAlbum { return $this->posicionEnAlbum; }
    public function banda(): TextoNoVacio { return $this->banda; }
    public function interprete(): TextoNoVacio { return $this->interprete; }
    public function autor(): TextoNoVacio { return $this->autor; }
    public function fechaLanzamiento(): FechaLanzamiento { return $this->fechaLanzamiento; }
}
