<?php

namespace App\Application\Auth\Port\In;

use App\Application\Auth\Response\SesionResponse;

interface ValidarTokenUseCase
{
    /** @throws \App\Domain\Auth\Exception\TokenInvalidoException */
    public function validar(string $token): SesionResponse;
}
