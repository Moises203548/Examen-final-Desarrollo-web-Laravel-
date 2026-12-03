<?php

namespace App\EntryPoints\Rest\V1\Resource;

use App\Application\Usuario\Response\UsuarioResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var UsuarioResponse $u */
        $u = $this->resource;

        return ['id' => $u->id, 'nombre' => $u->nombre, 'rol' => $u->rol]; // jamás la clave
    }
}
