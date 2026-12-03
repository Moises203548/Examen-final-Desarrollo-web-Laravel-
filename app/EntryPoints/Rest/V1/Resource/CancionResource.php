<?php

namespace App\EntryPoints\Rest\V1\Resource;

use App\Application\Cancion\Response\CancionResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CancionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var CancionResponse $c */
        $c = $this->resource;

        return [
            'id' => $c->id,
            'nombre' => $c->nombre,
            'ritmo' => $c->ritmo,
            'duracion' => $c->duracion, // segundos
            'album' => $c->album,
            'posicionEnAlbum' => $c->posicionEnAlbum,
            'banda' => $c->banda,
            'interprete' => $c->interprete,
            'autor' => $c->autor,
            'fechaLanzamiento' => $c->fechaLanzamiento,
        ];
    }
}
