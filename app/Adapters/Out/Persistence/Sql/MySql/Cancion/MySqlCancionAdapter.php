<?php

namespace App\Adapters\Out\Persistence\Sql\MySql\Cancion;

use App\Domain\Cancion\Exception\PosicionEnAlbumOcupadaException;
use App\Domain\Cancion\Model\Cancion;
use App\Domain\Cancion\Port\Out\CancionRepository;
use App\Domain\Cancion\ValueObject\CancionId;
use App\Domain\Cancion\ValueObject\PosicionEnAlbum;
use App\Domain\Shared\ValueObject\TextoNoVacio;
use Illuminate\Database\UniqueConstraintViolationException;

/** Adaptador de salida: implementa el puerto CancionRepository con Eloquent + MySQL. */
final class MySqlCancionAdapter implements CancionRepository
{
    public function __construct(private readonly CancionPersistenceMapper $mapper)
    {
    }

    public function guardar(Cancion $cancion): void
    {
        try {
            CancionEntity::query()->updateOrCreate(
                ['id' => $cancion->id()->valor()],
                $this->mapper->aFila($cancion),
            );
        } catch (UniqueConstraintViolationException) {
            // Red de seguridad ante peticiones concurrentes: el índice único (album, posicion_en_album) manda.
            throw PosicionEnAlbumOcupadaException::en($cancion->album()->valor(), $cancion->posicionEnAlbum()->valor());
        }
    }

    public function buscarPorId(CancionId $id): ?Cancion
    {
        $fila = CancionEntity::query()->find($id->valor());

        return $fila ? $this->mapper->aDominio($fila) : null;
    }

    public function listar(): array
    {
        return CancionEntity::query()->orderBy('album')->orderBy('posicion_en_album')->get()
            ->map(fn (CancionEntity $f) => $this->mapper->aDominio($f))
            ->all();
    }

    public function eliminar(CancionId $id): void
    {
        CancionEntity::query()->whereKey($id->valor())->delete();
    }

    public function existeEnAlbumPosicion(TextoNoVacio $album, PosicionEnAlbum $posicion, ?CancionId $excluir = null): bool
    {
        return CancionEntity::query()
            ->where('album', $album->valor())
            ->where('posicion_en_album', $posicion->valor())
            ->when($excluir, fn ($q) => $q->where('id', '!=', $excluir->valor()))
            ->exists();
    }
}
