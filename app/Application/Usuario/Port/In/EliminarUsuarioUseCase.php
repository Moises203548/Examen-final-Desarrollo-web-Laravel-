<?php

namespace App\Application\Usuario\Port\In;

use App\Application\Usuario\Command\EliminarUsuarioCommand;

interface EliminarUsuarioUseCase
{
    public function eliminar(EliminarUsuarioCommand $comando): void;
}
