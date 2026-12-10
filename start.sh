#!/usr/bin/env bash
# Lab 7: start MariaDB (in Docker) and the PHP built-in server inside a GitHub Codespace.
# Usage: bash start.sh
set -e

if ! docker ps -a --format '{{.Names}}' | grep -qx lab7-db; then
  docker run -d --name lab7-db \
    -e MARIADB_ROOT_PASSWORD=lab7pass \
    -e MARIADB_DATABASE=lab7 \
    -p 3306:3306 \
    -v lab7-db-data:/var/lib/mysql \
    mariadb:11
else
  docker start lab7-db
fi

echo "Waiting for the database to start..."
for i in $(seq 1 30); do
  if docker exec lab7-db mariadb-admin ping -uroot -plab7pass --silent 2>/dev/null; then break; fi
  sleep 2
done

echo "PHP version: $(php -r 'echo PHP_VERSION;')"
echo "Open the forwarded port 8000 and go to /diag.php"
DB_HOST=127.0.0.1 DB_NAME=lab7 DB_USER=root DB_PASS=lab7pass php -S 0.0.0.0:8000
