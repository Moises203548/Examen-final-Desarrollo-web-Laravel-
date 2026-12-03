<?php

namespace App\Application\Auth\Port\In;

use App\Application\Auth\Command\LoginCommand;
use App\Application\Auth\Response\TokenResponse;

interface LoginUseCase
{
    public function iniciarSesion(LoginCommand $comando): TokenResponse;
}
