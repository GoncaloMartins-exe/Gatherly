#!/usr/bin/env bash
set -euo pipefail

cd /var/www

# 1. Garantir que as pastas de destino e do sistema existem
mkdir -p storage/app/public
mkdir -p storage/framework/{cache,sessions,views} 
mkdir -p bootstrap/cache
mkdir -p public  # Garante que a pasta public existe

# 2. Corrigir permissões iniciais
chown -R www-data:www-data storage bootstrap/cache public

# 3. Limpar links antigos ou pastas que possam causar conflito
rm -rf public/storage

# 4. Criar o link simbólico de forma forçada
# Usamos o comando nativo do linux 'ln' se o artisan falhar por algum motivo
php artisan storage:link --force || ln -s /var/www/storage/app/public /var/www/public/storage

# 5. Corrigir permissões apenas no que existe
chown -R www-data:www-data storage bootstrap/cache
if [ -e public/storage ]; then
    chown -h www-data:www-data public/storage
fi

# Limpar e fazer cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# --- Configuração do CRON ---
printenv >> /etc/environment
echo "* * * * * cd /var/www && /usr/local/bin/php artisan schedule:run >> /var/www/storage/logs/cron.log 2>&1" > cronfile
crontab cronfile
rm cronfile
cron

# Iniciar serviços
php-fpm -D
exec nginx -g "daemon off;"