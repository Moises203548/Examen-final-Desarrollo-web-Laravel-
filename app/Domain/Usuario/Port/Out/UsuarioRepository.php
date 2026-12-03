<?php

namespace App\Domain\Usuario\Port\Out;

use App\Domain\Usuario\Model\Usuario;
use App\Domain\Usuario\ValueObject\NombreUsuario;
use App\Domain\Usuario\ValueObject\UsuarioId;

/** Puerto de salida de persistencia de usuarios. */
interface UsuarioRepository
{
    public function guardar(Usuario $usuario): void;

    public function buscarPorId(UsuarioId $id): ?Usuario;

    public function buscarPorNombre(NombreUsuario $nombre): ?Usuario;

    /** @return Usuario[] */
    public function listar(): array;

    public function eliminar(UsuarioId $id): void;
}
