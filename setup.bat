@echo off
setlocal enabledelayedexpansion

echo 🎬 StreamFlix - Setup Rapido
echo ================================

echo 📦 Iniciando servicios con Docker...
docker-compose up -d --build

echo ⏳ Esperando que MongoDB e Interaction Laravel se inicien...
timeout /t 5 /nobreak

echo 📚 Configurando Laravel...
if not exist "interaction-laravel\.env" (
    echo 📋 Copiando .env.example a .env...
    copy interaction-laravel\.env.example interaction-laravel\.env
)

echo 🔑 Generando clave de aplicación...
docker-compose exec -T interaction-laravel php artisan key:generate --force

echo 🔄 Ejecutando migraciones...
docker-compose exec -T interaction-laravel php artisan migrate --force

echo 🌱 Poblando historial con datos...
docker-compose exec -T interaction-laravel php artisan seed:historial

echo 📡 Sincronizando catálogo con MongoDB y TMDB (Pósters y Tráilers Reales)...
curl -s http://localhost:3001/seed

echo.
echo ✅ ¡Setup completado!
echo.
echo 🌐 Accede a:
echo    Dashboard: http://localhost:8000
echo    Catálogo (EJS con Trailers Embeds): http://localhost:3001/contenido
echo    Catálogo (React): http://localhost:5173/catalog
echo    Historial Usuario 1: http://localhost:8000/api/historial/usuario/1/ui
echo.
echo 📖 Para más información, ver INSTRUCCIONES.md
pause
