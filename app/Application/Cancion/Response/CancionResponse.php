<?php

namespace App\Application\Cancion\Response;

final readonly class CancionResponse
{
    public function __construct(
        public string $id,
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
