#!/usr/bin/env bash
# -------------------------------------------------------------------
# docker_run.sh — Entrypoint script for LBAW Laravel + Nginx container
#
# This script prepares Laravel’s caches for production
# and starts both PHP-FPM (background) and Nginx (foreground).
# -------------------------------------------------------------------
set -euo pipefail

cd /var/www

# 1. Garantir que TODA a estrutura de pastas existe (incluindo a de uploads)
mkdir -p storage/app/public
mkdir -p storage/framework/{cache,sessions,views} 
mkdir -p bootstrap/cache

# 2. Corrigir permissões antes de tentar criar o link
chown -R www-data:www-data storage bootstrap/cache

# 3. Limpar links antigos ou pastas que possam causar conflito
rm -rf public/storage

# 4. Criar o link simbólico de forma limpa
php artisan storage:link --force || true

chown -R www-data:www-data storage bootstrap/cache public/storage

# Clear and cache Laravel configuration for faster boot
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Rebuild optimized caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# -------------------------------------------------------------------
# Configuração do CRON 
# -------------------------------------------------------------------

# 1. TRUQUE IMPORTANTE: Copiar as variáveis de ambiente do Docker para onde o Cron as consiga ler.
printenv >> /etc/environment

# 2. Configurar o Cron Job
echo "* * * * * cd /var/www && /usr/local/bin/php artisan schedule:run >> /var/www/storage/logs/cron.log 2>&1" > cronfile

crontab cronfile
rm cronfile
cron

# Start PHP-FPM in background
php-fpm -D

# Start nginx in foreground (keeps container alive)
exec nginx -g "daemon off;"