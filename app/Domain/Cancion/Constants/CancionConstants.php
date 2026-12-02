<?php

namespace App\Domain\Cancion\Constants;

final class CancionConstants
{
    public const TEXTO_MAX = 150;
    public const RITMO_MAX = 50;
    public const DURACION_MIN_SEGUNDOS = 1;
    public const DURACION_MAX_SEGUNDOS = 7200;
    public const POSICION_MIN = 1;
    public const POSICION_MAX = 999;
    public const FORMATO_FECHA = 'Y-m-d';
}
