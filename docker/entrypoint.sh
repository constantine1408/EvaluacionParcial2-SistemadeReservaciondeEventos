#!/bin/sh
set -e

# Espera a que MySQL acepte conexiones antes de crear las tablas.
echo "Esperando la base de datos en ${DB_HOST}:${DB_PORT}..."
i=0
until php -r '
    try {
        new PDO("mysql:host=" . getenv("DB_HOST") . ";port=" . getenv("DB_PORT"), getenv("DB_USER"), getenv("DB_PASS"));
    } catch (Throwable $e) { exit(1); }
' 2>/dev/null; do
    i=$((i + 1))
    if [ "$i" -ge 60 ]; then
        echo "La base de datos no respondió en 60 segundos." >&2
        exit 1
    fi
    sleep 1
done

php /var/www/html/database/instalar.php
exec apache2-foreground
