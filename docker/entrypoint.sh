#!/bin/sh
set -e

cd /var/www/html

echo "======================================================"
echo "   SGE - Inicializando Conteiner ($1)                 "
echo "======================================================"

# 1. Garantir que o arquivo .env exista
if [ ! -f ".env" ]; then
    echo "-> Criando arquivo .env a partir de .env.example..."
    cp .env.example .env
fi

# 2. Garantir estrutura de pastas do storage (incluindo uploads publicos) e permissoes
mkdir -p storage/app/public \
         storage/framework/sessions \
         storage/framework/views \
         storage/framework/cache/data \
         storage/logs \
         bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# 3. Gerar APP_KEY apenas se nao estiver definida via variavel de ambiente nem no .env
if [ -z "$APP_KEY" ] && ! grep -q "^APP_KEY=base64:" .env; then
    echo "-> Gerando APP_KEY do Laravel..."
    php artisan key:generate --force
fi

# 4. Aguardar o banco de dados estar disponivel (caso seja MySQL)
if [ "$DB_CONNECTION" = "mysql" ]; then
    echo "-> Aguardando conexao com o MySQL em ${DB_HOST:-db}:${DB_PORT:-3306}..."
    MAX_TRIES=30
    COUNT=0
    until php -r "new PDO('mysql:host=' . (getenv('DB_HOST') ?: 'db') . ';port=' . (getenv('DB_PORT') ?: '3306') . ';dbname=' . (getenv('DB_DATABASE') ?: 'sge'), getenv('DB_USERNAME') ?: 'sge', getenv('DB_PASSWORD') ?: 'sge_secret');" >/dev/null 2>&1; do
        COUNT=$((COUNT + 1))
        if [ $COUNT -ge $MAX_TRIES ]; then
            echo "[!] Tempo limite esgotado aguardando o MySQL."
            exit 1
        fi
        echo "   ... MySQL ainda indisponivel (tentativa $COUNT/$MAX_TRIES). Aguardando 2s..."
        sleep 2
    done
    echo "-> Conexao com o MySQL estabelecida!"
fi

# 5. Se for o conteiner principal (php-fpm), sincronizar assets, linkar storage e rodar migracoes/seeders
if [ "$1" = "php-fpm" ]; then
    # Sincronizar assets compilados do Vite com o volume compartilhado do Nginx (se nao estiver em modo Vite HMR)
    if [ -d "public/build-cache" ] && [ ! -f "public/hot" ]; then
        echo "-> Sincronizando assets compilados do Vite (public/build)..."
        mkdir -p public/build
        rm -rf public/build/*
        cp -r public/build-cache/* public/build/
    fi

    # Criar link simbolico para uploads publicos (storage/app/public -> public/storage)
    if [ ! -L "public/storage" ]; then
        echo "-> Vinculando diretorio de uploads publicos (storage:link)..."
        php artisan storage:link --force >/dev/null 2>&1 || true
    fi

    # Executar migracoes
    echo "-> Executando migracoes do banco de dados..."
    php artisan migrate --force

    # Executar DashboardSeeder apenas se o banco estiver sem usuarios
    USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require_once 'bootstrap/app.php'; \$kernel = \$app->make(Illuminate\Contracts\Console\Kernel::class); \$kernel->bootstrap(); echo \App\Models\User::count();" 2>/dev/null || echo "0")
    if [ "$USER_COUNT" = "0" ] || [ -z "$USER_COUNT" ]; then
        echo "-> Banco vazio detectado. Populando dados iniciais (DashboardSeeder)..."
        php artisan db:seed --class=DashboardSeeder --force
    else
        echo "-> Dados iniciais ja presentes ($USER_COUNT usuarios). Pulando seeder."
    fi

    # Limpar caches de configuracao para refletir variaveis do Docker
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear

    echo "======================================================"
    echo "   SGE Pronto! Servidor disponivel em :8000           "
    echo "======================================================"
else
    # Aguardar as migracoes do conteiner principal antes de iniciar o queue:work
    echo "-> Inicializando worker secundário ($*)..."
    sleep 3
fi

exec "$@"
