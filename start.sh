#!/bin/bash
set -e

echo "=== Starting Philippine Red Cross Certificate System ==="
echo "PORT: ${PORT:-8000}"

echo "=== Running migrations ==="
php artisan migrate --force --no-interaction
echo "Migrations done!"

echo "=== Creating session table ==="
php artisan session:table 2>/dev/null || echo "Session table migration already exists"
php artisan migrate --force --no-interaction

echo "=== Seeding admin user ==="
php artisan db:seed --class=AdminSeeder --force --no-interaction
echo "Admin seeded! Username: admin, Password: admin"

echo "=== Clearing caches ==="
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo "=== Starting scheduler in background ==="
php artisan schedule:work &

echo "=== Starting server on port ${PORT:-8000} ==="
exec php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
