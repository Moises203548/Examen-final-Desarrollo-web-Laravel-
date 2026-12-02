<?php

namespace App\Domain\Shared\Exception;

/** La operación choca con el estado actual, p. ej. duplicados (HTTP 409) */
class ConflictoException extends ReglaDeDominioException
{
}
