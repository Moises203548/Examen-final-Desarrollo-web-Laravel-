<?php

namespace App\EntryPoints\Rest\V1\Controller;

use App\Application\Auth\Port\In\LoginUseCase;
use App\Application\Auth\Port\In\RegistrarseUseCase;
use App\Application\Auth\Response\SesionResponse;
use App\Application\Usuario\Port\In\ObtenerUsuarioUseCase;
use App\Application\Usuario\Query\ObtenerUsuarioQuery;
use App\EntryPoints\Rest\V1\Mapper\AuthRestMapper;
use App\EntryPoints\Rest\V1\Middleware\JwtAuthenticate;
use App\EntryPoints\Rest\V1\Request\LoginRequest;
use App\EntryPoints\Rest\V1\Request\RegistroRequest;
use App\EntryPoints\Rest\V1\Resource\TokenResource;
use App\EntryPoints\Rest\V1\Resource\UsuarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuthController
{
    public function __construct(
        private readonly LoginUseCase $login,
        private readonly RegistrarseUseCase $registrarse,
        private readonly ObtenerUsuarioUseCase $obtenerUsuario,
    ) {
    }

    public function register(RegistroRequest $request): JsonResponse
    {
        $usuario = $this->registrarse->registrarse(AuthRestMapper::aRegistro($request));

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }

    public function login(LoginRequest $request): TokenResource
    {
        return new TokenResource($this->login->iniciarSesion(AuthRestMapper::aLogin($request)));
    }

    public function me(Request $request): UsuarioResource
    {
        /** @var SesionResponse $sesion */
        $sesion = $request->attributes->get(JwtAuthenticate::ATRIBUTO_SESION);

        return new UsuarioResource($this->obtenerUsuario->obtener(new ObtenerUsuarioQuery($sesion->usuarioId)));
    }
}
