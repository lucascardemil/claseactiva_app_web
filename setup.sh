# ...existing code...
#!/usr/bin/env bash
set -euo pipefail

# Ejecutar desde la raíz del proyecto (donde está docker-compose.yml)
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

echo "Comprobando Docker..."
command -v docker >/dev/null 2>&1 || { echo "Docker no encontrado. Instala Docker Desktop y vuelve a intentar."; exit 1; }

echo "Levantando contenedores (docker compose up --build -d)..."
docker compose up --build -d

# Esperar a que el contenedor de MySQL exista y responda (timeout)
echo "Esperando a que el contenedor de la base de datos se inicie..."
TRIES=0
MAX_TRIES=24
until docker ps --format '{{.Names}}' | grep -q '^laravel-vue-db$' || [ $TRIES -ge $MAX_TRIES ]; do
  TRIES=$((TRIES+1))
  printf "."
  sleep 2
done
echo
if [ $TRIES -ge $MAX_TRIES ]; then
  echo "Advertencia: el contenedor de DB no apareció. Revisa 'docker compose ps' y 'docker compose logs db'."
fi

# Asegurar .env con las variables de DB correctas dentro del contenedor app
echo "Configurando .env dentro del contenedor app..."
docker exec -it laravel-vue-app bash -lc "\
cp .env.example .env 2>/dev/null || true && \
sed -i 's/^DB_HOST=.*/DB_HOST=db/' .env || echo 'DB_HOST=db' >> .env && \
sed -i 's/^DB_PORT=.*/DB_PORT=3306/' .env || echo 'DB_PORT=3306' >> .env && \
sed -i 's/^DB_DATABASE=.*/DB_DATABASE=claseactiva_bd/' .env || echo 'DB_DATABASE=claseactiva_bd' >> .env && \
sed -i 's/^DB_USERNAME=.*/DB_USERNAME=claseactiva_user/' .env || echo 'DB_USERNAME=claseactiva_user' >> .env && \
sed -i 's/^DB_PASSWORD=.*/DB_PASSWORD=7txpjtQCkwnx\\./' .env || echo 'DB_PASSWORD=7txpjtQCkwnx.' >> .env"

# Esperar a que MySQL responda y ejecutar composer + migraciones con reintentos
echo "Esperando a que MySQL responda (desde el contenedor app) y ejecutando composer + migrate..."
# ...existing code...
docker exec -it laravel-vue-app bash -lc "\
TRIES=0; MAX=40; until mysqladmin ping -h db -u root -proot --silent >/dev/null 2>&1 || [ \$TRIES -ge \$MAX ]; do TRIES=\$((TRIES+1)); printf '.'; sleep 3; done; \
if [ \$TRIES -ge \$MAX ]; then echo 'MySQL no listo desde app: revisa docker compose logs db'; exit 1; fi; \
composer install --no-interaction --prefer-dist --optimize-autoloader || true; \
php artisan key:generate || true; \
php artisan migrate --force || true; \
php artisan db:seed --force || true; \
php artisan storage:link || true; \
php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear"
# ...existing code...

# Ajustar permisos (intentar chown, luego chmod 775, fallback chmod 777 si es necesario)
echo "Ajustando permisos en storage y bootstrap/cache..."
docker exec -u 0 -it laravel-vue-app bash -lc "\
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true && \
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true"

# Probar si la app puede escribir en storage; si no, aplicar chmod 777 (necesario en algunos mounts de Windows)
docker exec -it laravel-vue-app bash -lc "php -r 'file_put_contents(\"/var/www/html/storage/setup_test.txt\",\"ok\");' 2>/dev/null || true"
if docker exec -it laravel-vue-app bash -lc "[ -f /var/www/html/storage/setup_test.txt ] && echo ok || echo no" | grep -q no; then
  echo "No se pudo escribir en storage; aplicando chmod 777 (solo si es necesario en entornos Windows)."
  docker exec -u 0 -it laravel-vue-app bash -lc "chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache"
fi
docker exec -it laravel-vue-app bash -lc "rm -f /var/www/html/storage/setup_test.txt 2>/dev/null || true"

echo "Reiniciando servicios web, app y node..."
docker compose restart app web node || true

cat <<EOF

Listo.

Accesos:
- App (Nginx): http://localhost:8081
- Vite dev server: http://localhost:5173
- MySQL (host): puerto 3307

Comandos útiles:
- Ver contenedores: docker compose ps
- Ver logs: docker compose logs -f app web node db
- Entrar al contenedor PHP: docker exec -it laravel-vue-app bash

EOF
# ...existing code...