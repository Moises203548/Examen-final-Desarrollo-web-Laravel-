#!/bin/sh
set -e

# Render entrega el puerto en $PORT
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan migrate --force
php artisan app:crear-admin || echo "Aviso: no se pudo crear el administrador (revisa ADMIN_NOMBRE / ADMIN_CLAVE)."

exec apache2-foreground
