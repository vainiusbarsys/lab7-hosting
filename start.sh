#!/usr/bin/env bash
# Lab 7: start MariaDB and a PHP server inside a GitHub Codespace.
# Usage: bash start.sh
set -e

if ! docker ps -a --format '{{.Names}}' | grep -qx lab7-db; then
  docker run -d --name lab7-db -e MARIADB_ROOT_PASSWORD=lab7pass -e MARIADB_DATABASE=lab7 \
    -p 3306:3306 -v lab7-db-data:/var/lib/mysql mariadb:11
else
  docker start lab7-db
fi

echo "Waiting for the database to start..."
for i in $(seq 1 30); do
  docker exec lab7-db mariadb-admin ping -uroot -plab7pass --silent 2>/dev/null && break
  sleep 2
done

export DB_HOST=127.0.0.1 DB_NAME=lab7 DB_USER=root DB_PASS=lab7pass
if php -m 2>/dev/null | grep -qi pdo_mysql; then
  echo "Using the Codespace's own PHP $(php -r 'echo PHP_VERSION;')"
  php -S 0.0.0.0:8000
else
  # The default Codespace PHP has no MySQL driver, so use the official PHP image instead.
  echo "Codespace PHP has no pdo_mysql driver - starting PHP 8.3 in Docker instead"
  docker run --rm -it --network host -v "$PWD":/app -w /app \
    -e DB_HOST -e DB_NAME -e DB_USER -e DB_PASS php:8.3-cli \
    sh -c "docker-php-ext-install pdo_mysql >/dev/null 2>&1 && php -S 0.0.0.0:8000"
fi
