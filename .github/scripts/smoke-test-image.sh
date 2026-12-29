#!/usr/bin/env bash
# Start the built image next to an empty Postgres, as production does, and check that it works.
# Usage: smoke-test-image.sh <image> <expected version>
set -euo pipefail

image="$1"
version="$2"
postgres="postgres:16-alpine@sha256:e7642ac3e515e24afb33f63eb6a21f3326e4c0ae6110129f5ef206ee48502c93"
id="wallet-smoke-$$"

cleanup() {
    status=$?
    [ "$status" -eq 0 ] || docker logs --tail 50 "$id-app" 2>&1 || true
    docker rm -f "$id-app" "$id-db" >/dev/null 2>&1 || true
    docker network rm "$id" >/dev/null 2>&1 || true
    exit "$status"
}
trap cleanup EXIT

docker network create "$id" >/dev/null
docker run -d --name "$id-db" --network "$id" \
    -e POSTGRES_DB=wallet -e POSTGRES_USER=wallet -e POSTGRES_PASSWORD=smoke "$postgres" >/dev/null

# Check over TCP: during first start Postgres briefly accepts socket connections, then restarts.
for _ in $(seq 1 30); do
    docker exec "$id-db" pg_isready -q -h 127.0.0.1 -U wallet -d wallet && break
    sleep 1
done

docker run -d --name "$id-app" --network "$id" -p 127.0.0.1::8000 \
    -e APP_ENV=production -e APP_DEBUG=false -e APP_KEY="base64:$(openssl rand -base64 32)" \
    -e LOG_CHANNEL=stderr -e DB_CONNECTION=pgsql -e DB_HOST="$id-db" -e DB_PORT=5432 \
    -e DB_DATABASE=wallet -e DB_USERNAME=wallet -e DB_PASSWORD=smoke "$image" >/dev/null
url="http://$(docker port "$id-app" 8000/tcp | head -1)"

docker exec "$id-app" php artisan migrate --force >/dev/null
echo "ok  migrations run in the image"

curl -fsS --retry 15 --retry-delay 1 --retry-all-errors -o /dev/null "$url/up"
echo "ok  /up"
curl -fsS "$url/" | grep -q 'name="password"'
echo "ok  login page (needs the database)"
test "$(curl -fsS "$url/version.txt")" = "$version"
echo "ok  /version.txt is $version"
