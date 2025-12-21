#!/usr/bin/env bash
# -------------------------------------------------------------------
# docker_run.sh — Entrypoint script for LBAW Laravel + Nginx
# -------------------------------------------------------------------

# 1. REMOVEMOS o -e para o script não ir abaixo se o artisan falhar
set -uo pipefail

cd /var/www

# 1. Garantir pastas do sistema
mkdir -p storage/app/public
mkdir -p storage/framework/{cache,sessions,views} 
mkdir -p bootstrap/cache
mkdir -p public 

# 2. Corrigir permissões iniciais
chown -R www-data:www-data storage bootstrap/cache public

# 3. Limpar links antigos
rm -rf public/storage

# 4. Criar o link simbólico
php artisan storage:link --force || ln -s /var/www/storage/app/public /var/www/public/storage || true

# 5. Corrigir permissões do link
chown -R www-data:www-data storage bootstrap/cache
if [ -e public/storage ]; then
    chown -h www-data:www-data public/storage
fi

# 6. LIMPEZA DE CACHE 
php artisan config:clear || echo "Aviso: Falha ao limpar config cache. Provavelmente faltam pacotes no vendor."
php artisan route:clear || true
php artisan view:clear || true
php artisan cache:clear || true


if [ "${APP_ENV:-development}" = "production" ]; then
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

# --- Configuração do CRON ---
printenv >> /etc/environment
echo "* * * * * cd /var/www && /usr/local/bin/php artisan schedule:run >> /var/www/storage/logs/cron.log 2>&1" > cronfile
crontab cronfile
rm cronfile
cron

# Iniciar serviços
php-fpm -D
exec nginx -g "daemon off;"