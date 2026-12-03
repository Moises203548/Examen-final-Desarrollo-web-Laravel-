<?php

namespace App\Adapters\Out\Persistence\Sql\MySql\Usuario;

use App\Domain\Usuario\Exception\NombreUsuarioEnUsoException;
use App\Domain\Usuario\Model\Usuario;
use App\Domain\Usuario\Port\Out\UsuarioRepository;
use App\Domain\Usuario\ValueObject\NombreUsuario;
use App\Domain\Usuario\ValueObject\UsuarioId;
use Illuminate\Database\UniqueConstraintViolationException;

/** Adaptador de salida: implementa el puerto UsuarioRepository con Eloquent + MySQL. */
final class MySqlUsuarioAdapter implements UsuarioRepository
{
    public function __construct(private readonly UsuarioPersistenceMapper $mapper)
    {
    }

    public function guardar(Usuario $usuario): void
    {
        try {
            UsuarioEntity::query()->updateOrCreate(
                ['id' => $usuario->id()->valor()],
                $this->mapper->aFila($usuario),
            );
        } catch (UniqueConstraintViolationException) {
            throw NombreUsuarioEnUsoException::conNombre($usuario->nombre()->valor());
        }
    }

    public function buscarPorId(UsuarioId $id): ?Usuario
    {
        $fila = UsuarioEntity::query()->find($id->valor());

        return $fila ? $this->mapper->aDominio($fila) : null;
    }

    public function buscarPorNombre(NombreUsuario $nombre): ?Usuario
    {
        $fila = UsuarioEntity::query()->where('nombre', $nombre->valor())->first();

        return $fila ? $this->mapper->aDominio($fila) : null;
    }

    public function listar(): array
    {
        return UsuarioEntity::query()->orderBy('nombre')->get()
            ->map(fn (UsuarioEntity $f) => $this->mapper->aDominio($f))
            ->all();
    }

    public function eliminar(UsuarioId $id): void
    {
        UsuarioEntity::query()->whereKey($id->valor())->delete();
    }
}
