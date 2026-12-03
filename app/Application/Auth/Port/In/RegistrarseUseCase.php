<?php

namespace App\Application\Auth\Port\In;

use App\Application\Auth\Command\RegistrarseCommand;
use App\Application\Usuario\Response\UsuarioResponse;

interface RegistrarseUseCase
{
    public function registrarse(RegistrarseCommand $comando): UsuarioResponse;
}
