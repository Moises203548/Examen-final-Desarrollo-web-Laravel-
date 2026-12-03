<?php

namespace App\Domain\Shared\Exception;

/** Base de todas las excepciones del dominio. El framework decide cómo mostrarlas (ver EntryPoints). */
abstract class ReglaDeDominioException extends \DomainException
{
}
