<?php

namespace App\EntryPoints\Rest\V1\Mapper;

use App\Application\Auth\Command\LoginCommand;
use App\Application\Auth\Command\RegistrarseCommand;
use App\EntryPoints\Rest\V1\Request\LoginRequest;
use App\EntryPoints\Rest\V1\Request\RegistroRequest;

final class AuthRestMapper
{
    public static function aLogin(LoginRequest $r): LoginCommand
    {
        return new LoginCommand($r->validated('nombre'), $r->validated('clave'));
    }

    public static function aRegistro(RegistroRequest $r): RegistrarseCommand
    {
        return new RegistrarseCommand($r->validated('nombre'), $r->validated('clave'));
    }
}
