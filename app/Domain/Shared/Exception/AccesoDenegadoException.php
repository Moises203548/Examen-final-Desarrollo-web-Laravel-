<?php

namespace App\Domain\Shared\Exception;

/** La identidad existe pero no tiene permiso (HTTP 403) */
class AccesoDenegadoException extends ReglaDeDominioException
{
}
