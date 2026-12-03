<?php

namespace App\Application\Usuario\Service;

use App\Application\Usuario\Command\ActualizarUsuarioCommand;
use App\Application\Usuario\Command\CrearUsuarioCommand;
use App\Application\Usuario\Command\EliminarUsuarioCommand;
use App\Application\Usuario\Mapper\UsuarioMapper;
use App\Application\Usuario\Port\In\ActualizarUsuarioUseCase;
use App\Application\Usuario\Port\In\CrearUsuarioUseCase;
use App\Application\Usuario\Port\In\EliminarUsuarioUseCase;
use App\Application\Usuario\Port\In\ListarUsuariosUseCase;
use App\Application\Usuario\Port\In\ObtenerUsuarioUseCase;
use App\Application\Usuario\Query\ListarUsuariosQuery;
use App\Application\Usuario\Query\ObtenerUsuarioQuery;
use App\Application\Usuario\Response\UsuarioResponse;
use App\Domain\Shared\Exception\ValidacionDominioException;
use App\Domain\Shared\Port\Out\PasswordHasher;
use App\Domain\Usuario\Exception\NombreUsuarioEnUsoException;
use App\Domain\Usuario\Exception\UsuarioNoEncontradoException;
use App\Domain\Usuario\Model\Usuario;
use App\Domain\Usuario\Port\Out\UsuarioRepository;
use App\Domain\Usuario\ValueObject\ClaveEnClaro;
use App\Domain\Usuario\ValueObject\NombreUsuario;
use App\Domain\Usuario\ValueObject\Rol;
use App\Domain\Usuario\ValueObject\UsuarioId;

/** Casos de uso del CRUD de usuarios. Solo conoce el dominio y los puertos de salida. */
final class UsuarioService implements
    CrearUsuarioUseCase,
    ActualizarUsuarioUseCase,
    EliminarUsuarioUseCase,
    ObtenerUsuarioUseCase,
    ListarUsuariosUseCase
{
    public function __construct(
        private readonly UsuarioRepository $usuarios,
        private readonly PasswordHasher $hasher,
    ) {
    }

    public function crear(CrearUsuarioCommand $comando): UsuarioResponse
    {
        $nombre = NombreUsuario::de($comando->nombre);
        $this->garantizarNombreLibre($nombre);

        $usuario = Usuario::crear(
            $nombre,
            $this->hasher->hash(ClaveEnClaro::de($comando->clave)->valor()),
            Rol::desde($comando->rol),
        );
        $this->usuarios->guardar($usuario);

        return UsuarioMapper::aResponse($usuario);
    }

    public function actualizar(ActualizarUsuarioCommand $comando): UsuarioResponse
    {
        $usuario = $this->buscarOFallar($comando->id);

        $nombre = $comando->nombre !== null ? NombreUsuario::de($comando->nombre) : null;
        if ($nombre !== null && !$nombre->equals($usuario->nombre())) {
            $this->garantizarNombreLibre($nombre);
        }
        $hash = $comando->clave !== null
            ? $this->hasher->hash(ClaveEnClaro::de($comando->clave)->valor())
            : null;
        $rol = $comando->rol !== null ? Rol::desde($comando->rol) : null;

        $usuario->actualizar($nombre, $hash, $rol);
        $this->usuarios->guardar($usuario);

        return UsuarioMapper::aResponse($usuario);
    }

    public function eliminar(EliminarUsuarioCommand $comando): void
    {
        // Regla del caso: un administrador no puede borrar su propia cuenta (evita quedarse sin acceso).
        if (strtolower($comando->id) === strtolower($comando->solicitanteId)) {
            throw new ValidacionDominioException('No puedes eliminar tu propia cuenta.');
        }

        $usuario = $this->buscarOFallar($comando->id);
        $this->usuarios->eliminar($usuario->id());
    }

    public function obtener(ObtenerUsuarioQuery $consulta): UsuarioResponse
    {
        return UsuarioMapper::aResponse($this->buscarOFallar($consulta->id));
    }

    public function listar(ListarUsuariosQuery $consulta): array
    {
        return array_map(UsuarioMapper::aResponse(...), $this->usuarios->listar());
    }

    private function buscarOFallar(string $id): Usuario
    {
        return $this->usuarios->buscarPorId(UsuarioId::de($id))
            ?? throw UsuarioNoEncontradoException::conId($id);
    }

    private function garantizarNombreLibre(NombreUsuario $nombre): void
    {
        if ($this->usuarios->buscarPorNombre($nombre) !== null) {
            throw NombreUsuarioEnUsoException::conNombre($nombre->valor());
        }
    }
}
