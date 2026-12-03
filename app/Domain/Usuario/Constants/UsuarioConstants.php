<?php

namespace App\Domain\Usuario\Constants;

final class UsuarioConstants
{
    public const NOMBRE_MIN = 3;
    public const NOMBRE_MAX = 50;
    public const CLAVE_MIN = 8;
    public const CLAVE_MAX = 72; // límite de bcrypt
    public const NOMBRE_PATRON = '/^[A-Za-z0-9._-]+$/';
}
