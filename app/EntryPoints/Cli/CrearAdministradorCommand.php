<?php

namespace App\EntryPoints\Cli;

use App\Application\Usuario\Command\CrearUsuarioCommand;
use App\Application\Usuario\Port\In\CrearUsuarioUseCase;
use App\Domain\Shared\Exception\ReglaDeDominioException;
use App\Domain\Usuario\Exception\NombreUsuarioEnUsoException;
use App\Domain\Usuario\ValueObject\Rol;
use Illuminate\Console\Command;

/**
 * Crea el administrador de prueba. Es idempotente: si ya existe, no hace nada.
 * Credenciales: argumentos o variables de entorno ADMIN_NOMBRE / ADMIN_CLAVE (nunca en el repositorio).
 */
class CrearAdministradorCommand extends Command
{
    protected $signature = 'app:crear-admin {nombre? : Usuario administrador} {clave? : Clave del administrador}';
    protected $description = 'Crea el usuario administrador de prueba (idempotente)';

    public function handle(CrearUsuarioUseCase $crearUsuario): int
    {
        $nombre = $this->argument('nombre') ?? config('hexagonal.admin.nombre');
        $clave = $this->argument('clave') ?? config('hexagonal.admin.clave');

        if (!$nombre || !$clave) {
            $this->warn('Sin ADMIN_NOMBRE / ADMIN_CLAVE: no se creó ningún administrador.');

            return self::SUCCESS;
        }

        try {
            $crearUsuario->crear(new CrearUsuarioCommand($nombre, $clave, Rol::ADMIN->value));
            $this->info("Administrador '{$nombre}' creado.");
        } catch (NombreUsuarioEnUsoException) {
            $this->info("El administrador '{$nombre}' ya existe.");
        } catch (ReglaDeDominioException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
