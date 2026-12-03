<?php

namespace App\Application\Cancion\Service;

use App\Application\Cancion\Command\ActualizarCancionCommand;
use App\Application\Cancion\Command\CrearCancionCommand;
use App\Application\Cancion\Command\EliminarCancionCommand;
use App\Application\Cancion\Mapper\CancionMapper;
use App\Application\Cancion\Port\In\ActualizarCancionUseCase;
use App\Application\Cancion\Port\In\CrearCancionUseCase;
use App\Application\Cancion\Port\In\EliminarCancionUseCase;
use App\Application\Cancion\Port\In\ListarCancionesUseCase;
use App\Application\Cancion\Port\In\ObtenerCancionUseCase;
use App\Application\Cancion\Query\ListarCancionesQuery;
use App\Application\Cancion\Query\ObtenerCancionQuery;
use App\Application\Cancion\Response\CancionResponse;
use App\Domain\Cancion\Exception\CancionNoEncontradaException;
use App\Domain\Cancion\Model\Cancion;
use App\Domain\Cancion\Port\Out\CancionRepository;
use App\Domain\Cancion\Service\GarantizaPosicionUnica;
use App\Domain\Cancion\ValueObject\CancionId;

/** Casos de uso del CRUD de canciones. */
final class CancionService implements
    CrearCancionUseCase,
    ActualizarCancionUseCase,
    EliminarCancionUseCase,
    ObtenerCancionUseCase,
    ListarCancionesUseCase
{
    public function __construct(
        private readonly CancionRepository $canciones,
        private readonly GarantizaPosicionUnica $posicionUnica,
    ) {
    }

    public function crear(CrearCancionCommand $comando): CancionResponse
    {
        $cancion = CancionMapper::aDominio($comando);
        $this->posicionUnica->verificar($cancion);
        $this->canciones->guardar($cancion);

        return CancionMapper::aResponse($cancion);
    }

    public function actualizar(ActualizarCancionCommand $comando): CancionResponse
    {
        $existente = $this->buscarOFallar($comando->id);

        $actualizada = CancionMapper::aDominio($comando->datos, $existente->id());
        $this->posicionUnica->verificar($actualizada);
        $this->canciones->guardar($actualizada);

        return CancionMapper::aResponse($actualizada);
    }

    public function eliminar(EliminarCancionCommand $comando): void
    {
        $this->canciones->eliminar($this->buscarOFallar($comando->id)->id());
    }

    public function obtener(ObtenerCancionQuery $consulta): CancionResponse
    {
        return CancionMapper::aResponse($this->buscarOFallar($consulta->id));
    }

    public function listar(ListarCancionesQuery $consulta): array
    {
        return array_map(CancionMapper::aResponse(...), $this->canciones->listar());
    }

    private function buscarOFallar(string $id): Cancion
    {
        return $this->canciones->buscarPorId(CancionId::de($id))
            ?? throw CancionNoEncontradaException::conId($id);
    }
}
