<?php

namespace App\Application\Cancion\Command;

final readonly class CrearCancionCommand
{
    public function __construct(
        public string $nombre,
        public string $ritmo,
        public int $duracion,
        public string $album,
        public int $posicionEnAlbum,
        public string $banda,
        public string $interprete,
        public string $autor,
        public string $fechaLanzamiento,
    ) {
    }
}
