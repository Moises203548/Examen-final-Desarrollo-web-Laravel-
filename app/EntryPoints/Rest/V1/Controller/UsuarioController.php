<?php

namespace App\EntryPoints\Rest\V1\Controller;

use App\Application\Auth\Response\SesionResponse;
use App\Application\Usuario\Command\EliminarUsuarioCommand;
use App\Application\Usuario\Port\In\ActualizarUsuarioUseCase;
use App\Application\Usuario\Port\In\CrearUsuarioUseCase;
use App\Application\Usuario\Port\In\EliminarUsuarioUseCase;
use App\Application\Usuario\Port\In\ListarUsuariosUseCase;
use App\Application\Usuario\Port\In\ObtenerUsuarioUseCase;
use App\Application\Usuario\Query\ListarUsuariosQuery;
use App\Application\Usuario\Query\ObtenerUsuarioQuery;
use App\EntryPoints\Rest\V1\Mapper\UsuarioRestMapper;
use App\EntryPoints\Rest\V1\Middleware\JwtAuthenticate;
use App\EntryPoints\Rest\V1\Request\ActualizarUsuarioRequest;
use App\EntryPoints\Rest\V1\Request\CrearUsuarioRequest;
use App\EntryPoints\Rest\V1\Resource\UsuarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** Todas estas rutas exigen rol ADMIN (ver routes/api.php). */
final class UsuarioController
{
    public function __construct(
        private readonly CrearUsuarioUseCase $crear,
        private readonly ActualizarUsuarioUseCase $actualizar,
        private readonly EliminarUsuarioUseCase $eliminar,
        private readonly ObtenerUsuarioUseCase $obtener,
        private readonly ListarUsuariosUseCase $listar,
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        return UsuarioResource::collection($this->listar->listar(new ListarUsuariosQuery()));
    }

    public function show(string $id): UsuarioResource
    {
        return new UsuarioResource($this->obtener->obtener(new ObtenerUsuarioQuery($id)));
    }

    public function store(CrearUsuarioRequest $request): JsonResponse
    {
        $usuario = $this->crear->crear(UsuarioRestMapper::aCrear($request));

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }

    public function update(ActualizarUsuarioRequest $request, string $id): UsuarioResource
    {
        return new UsuarioResource($this->actualizar->actualizar(UsuarioRestMapper::aActualizar($id, $request)));
    }

    public function destroy(Request $request, string $id): Response
    {
        /** @var SesionResponse $sesion */
        $sesion = $request->attributes->get(JwtAuthenticate::ATRIBUTO_SESION);
        $this->eliminar->eliminar(new EliminarUsuarioCommand($id, $sesion->usuarioId));

        return response()->noContent();
    }
}
