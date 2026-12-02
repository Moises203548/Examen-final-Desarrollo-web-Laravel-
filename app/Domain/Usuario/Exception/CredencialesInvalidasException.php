<?php

namespace App\Domain\Usuario\Exception;

use App\Domain\Shared\Exception\NoAutenticadoException;

final class CredencialesInvalidasException extends NoAutenticadoException
{
    public function __construct()
    {
        parent::__construct('Usuario o clave incorrectos.');
    }
}
