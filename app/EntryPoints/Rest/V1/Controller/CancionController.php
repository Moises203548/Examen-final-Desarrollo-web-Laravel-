<?php

namespace App\EntryPoints\Rest\V1\Controller;

use App\Application\Cancion\Command\EliminarCancionCommand;
use App\Application\Cancion\Port\In\ActualizarCancionUseCase;
use App\Application\Cancion\Port\In\CrearCancionUseCase;
use App\Application\Cancion\Port\In\EliminarCancionUseCase;
use App\Application\Cancion\Port\In\ListarCancionesUseCase;
use App\Application\Cancion\Port\In\ObtenerCancionUseCase;
use App\Application\Cancion\Query\ListarCancionesQuery;
use App\Application\Cancion\Query\ObtenerCancionQuery;
use App\EntryPoints\Rest\V1\Mapper\CancionRestMapper;
use App\EntryPoints\Rest\V1\Request\GuardarCancionRequest;
use App\EntryPoints\Rest\V1\Resource\CancionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** Leer: ADMIN y USER. Crear, actualizar y eliminar: solo ADMIN (ver routes/api.php). */
final class CancionController
{
    public function __construct(
        private readonly CrearCancionUseCase $crear,
        private readonly ActualizarCancionUseCase $actualizar,
        private readonly EliminarCancionUseCase $eliminar,
        private readonly ObtenerCancionUseCase $obtener,
        private readonly ListarCancionesUseCase $listar,
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        return CancionResource::collection($this->listar->listar(new ListarCancionesQuery()));
    }

    public function show(string $id): CancionResource
    {
        return new CancionResource($this->obtener->obtener(new ObtenerCancionQuery($id)));
    }

    public function store(GuardarCancionRequest $request): JsonResponse
    {
        $cancion = $this->crear->crear(CancionRestMapper::aCrear($request));

        return (new CancionResource($cancion))->response()->setStatusCode(201);
    }

    public function update(GuardarCancionRequest $request, string $id): CancionResource
    {
        return new CancionResource($this->actualizar->actualizar(CancionRestMapper::aActualizar($id, $request)));
    }

    public function destroy(string $id): Response
    {
        $this->eliminar->eliminar(new EliminarCancionCommand($id));

        return response()->noContent();
    }
}
