<?php

namespace App\Domain\Usuario\Model;

use App\Domain\Usuario\ValueObject\NombreUsuario;
use App\Domain\Usuario\ValueObject\Rol;
use App\Domain\Usuario\ValueObject\UsuarioId;

final class Usuario
{
    public function __construct(
        private readonly UsuarioId $id,
        private NombreUsuario $nombre,
        private string $claveHash,
        private Rol $rol,
    ) {
    }

    public static function crear(NombreUsuario $nombre, string $claveHash, Rol $rol): self
    {
        return new self(UsuarioId::generar(), $nombre, $claveHash, $rol);
    }

    /** Solo cambia lo que llega distinto de null. */
    public function actualizar(?NombreUsuario $nombre, ?string $claveHash, ?Rol $rol): void
    {
        $this->nombre = $nombre ?? $this->nombre;
        $this->claveHash = $claveHash ?? $this->claveHash;
        $this->rol = $rol ?? $this->rol;
    }

    public function id(): UsuarioId
    {
        return $this->id;
    }

    public function nombre(): NombreUsuario
    {
        return $this->nombre;
    }

    public function claveHash(): string
    {
        return $this->claveHash;
    }

    public function rol(): Rol
    {
        return $this->rol;
    }
}
