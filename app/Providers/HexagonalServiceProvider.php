<?php

namespace App\Providers;

use App\Adapters\Out\Persistence\Sql\MySql\Cancion\MySqlCancionAdapter;
use App\Adapters\Out\Persistence\Sql\MySql\Usuario\MySqlUsuarioAdapter;
use App\Adapters\Out\Security\BcryptPasswordHasher;
use App\Adapters\Out\Security\FirebaseJwtTokenService;
use App\Application\Auth\Port\In\LoginUseCase;
use App\Application\Auth\Port\In\RegistrarseUseCase;
use App\Application\Auth\Port\In\ValidarTokenUseCase;
use App\Application\Auth\Service\AuthService;
use App\Application\Cancion\Port\In\ActualizarCancionUseCase;
use App\Application\Cancion\Port\In\CrearCancionUseCase;
use App\Application\Cancion\Port\In\EliminarCancionUseCase;
use App\Application\Cancion\Port\In\ListarCancionesUseCase;
use App\Application\Cancion\Port\In\ObtenerCancionUseCase;
use App\Application\Cancion\Service\CancionService;
use App\Application\Usuario\Port\In\ActualizarUsuarioUseCase;
use App\Application\Usuario\Port\In\CrearUsuarioUseCase;
use App\Application\Usuario\Port\In\EliminarUsuarioUseCase;
use App\Application\Usuario\Port\In\ListarUsuariosUseCase;
use App\Application\Usuario\Port\In\ObtenerUsuarioUseCase;
use App\Application\Usuario\Service\UsuarioService;
use App\Domain\Auth\Port\Out\TokenService;
use App\Domain\Cancion\Port\Out\CancionRepository;
use App\Domain\Shared\Port\Out\PasswordHasher;
use App\Domain\Usuario\Port\Out\UsuarioRepository;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

/**
 * Único lugar donde se conectan los puertos con sus implementaciones.
 * Para cambiar de base de datos o de librería JWT solo se cambia un bind de este archivo.
 */
class HexagonalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Puertos de salida -> adaptadores
        $this->app->bind(UsuarioRepository::class, MySqlUsuarioAdapter::class);
        $this->app->bind(CancionRepository::class, MySqlCancionAdapter::class);
        $this->app->bind(PasswordHasher::class, BcryptPasswordHasher::class);
        $this->app->singleton(TokenService::class, function () {
            $secreto = (string) config('hexagonal.jwt.secret');
            if (strlen($secreto) < 32) {
                throw new \RuntimeException('JWT_SECRET debe tener al menos 32 caracteres.');
            }

            return new FirebaseJwtTokenService(
                $secreto,
                (int) config('hexagonal.jwt.ttl_minutes') * 60,
                (string) config('hexagonal.jwt.issuer'),
            );
        });

        // Puertos de entrada (casos de uso) -> servicios de aplicación
        $servicios = [
            UsuarioService::class => [
                CrearUsuarioUseCase::class, ActualizarUsuarioUseCase::class, EliminarUsuarioUseCase::class,
                ObtenerUsuarioUseCase::class, ListarUsuariosUseCase::class,
            ],
            CancionService::class => [
                CrearCancionUseCase::class, ActualizarCancionUseCase::class, EliminarCancionUseCase::class,
                ObtenerCancionUseCase::class, ListarCancionesUseCase::class,
            ],
            AuthService::class => [LoginUseCase::class, RegistrarseUseCase::class, ValidarTokenUseCase::class],
        ];
        foreach ($servicios as $servicio => $casosDeUso) {
            foreach ($casosDeUso as $casoDeUso) {
                $this->app->bind($casoDeUso, $servicio);
            }
        }
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
