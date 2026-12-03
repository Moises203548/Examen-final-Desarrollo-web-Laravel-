<?php

namespace App\Application\Auth\Service;

use App\Application\Auth\Command\LoginCommand;
use App\Application\Auth\Command\RegistrarseCommand;
use App\Application\Auth\Port\In\LoginUseCase;
use App\Application\Auth\Port\In\RegistrarseUseCase;
use App\Application\Auth\Port\In\ValidarTokenUseCase;
use App\Application\Auth\Response\SesionResponse;
use App\Application\Auth\Response\TokenResponse;
use App\Application\Usuario\Command\CrearUsuarioCommand;
use App\Application\Usuario\Mapper\UsuarioMapper;
use App\Application\Usuario\Port\In\CrearUsuarioUseCase;
use App\Application\Usuario\Response\UsuarioResponse;
use App\Domain\Auth\Exception\TokenInvalidoException;
use App\Domain\Auth\Port\Out\TokenService;
use App\Domain\Shared\Exception\ValidacionDominioException;
use App\Domain\Shared\Port\Out\PasswordHasher;
use App\Domain\Usuario\Exception\CredencialesInvalidasException;
use App\Domain\Usuario\Port\Out\UsuarioRepository;
use App\Domain\Usuario\ValueObject\NombreUsuario;
use App\Domain\Usuario\ValueObject\Rol;

final class AuthService implements LoginUseCase, RegistrarseUseCase, ValidarTokenUseCase
{
    public function __construct(
        private readonly UsuarioRepository $usuarios,
        private readonly PasswordHasher $hasher,
        private readonly TokenService $tokens,
        private readonly CrearUsuarioUseCase $crearUsuario,
    ) {
    }

    public function iniciarSesion(LoginCommand $comando): TokenResponse
    {
        try {
            $usuario = $this->usuarios->buscarPorNombre(NombreUsuario::de($comando->nombre));
        } catch (ValidacionDominioException) {
            throw new CredencialesInvalidasException(); // no revelamos si el formato o el usuario fallaron
        }

        if ($usuario === null || !$this->hasher->verificar($comando->clave, $usuario->claveHash())) {
            throw new CredencialesInvalidasException();
        }

        $token = $this->tokens->generar($usuario);

        return new TokenResponse($token->valor, 'Bearer', $token->expiraEnSegundos, UsuarioMapper::aResponse($usuario));
    }

    /** Registro público: siempre crea un usuario común (USER). Un ADMIN solo lo crea otro ADMIN. */
    public function registrarse(RegistrarseCommand $comando): UsuarioResponse
    {
        return $this->crearUsuario->crear(new CrearUsuarioCommand($comando->nombre, $comando->clave, Rol::USER->value));
    }

    public function validar(string $token): SesionResponse
    {
        $id = $this->tokens->validar($token);

        // El rol se lee de la base de datos, no del token: si cambia o se borra el usuario, aplica de inmediato.
        $usuario = $this->usuarios->buscarPorId($id)
            ?? throw new TokenInvalidoException('El usuario del token ya no existe.');

        return new SesionResponse($usuario->id()->valor(), $usuario->nombre()->valor(), $usuario->rol()->value);
    }
}
