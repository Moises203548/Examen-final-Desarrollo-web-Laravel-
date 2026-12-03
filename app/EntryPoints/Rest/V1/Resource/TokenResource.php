<?php

namespace App\EntryPoints\Rest\V1\Resource;

use App\Application\Auth\Response\TokenResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TokenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var TokenResponse $t */
        $t = $this->resource;

        return [
            'accessToken' => $t->accessToken,
            'tokenType' => $t->tokenType,
            'expiresIn' => $t->expiresIn,
            'usuario' => new UsuarioResource($t->usuario),
        ];
    }
}
