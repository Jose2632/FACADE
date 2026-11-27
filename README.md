# Facade

Aplicacion de publicaciones, comentarios, likes y seguidores con Laravel y Livewire.

## Requisitos

- PHP 8.4.1 o PHP 8.5, con las extensiones requeridas por Laravel, GD y PDO MySQL.
- Composer 2.
- Node.js 20.19.x o superior dentro de la version 20, o 22.12 o superior.
- MySQL o MariaDB compatible con Laravel.

## Instalacion

1. Instala las dependencias con `composer install` y `npm ci`.
2. Copia `.env.example` a `.env` si no existe y configura la base de datos.
3. Si `APP_KEY` esta vacia, ejecuta `php artisan key:generate` antes de guardar datos cifrados. No cambies una clave existente sin evaluar sus consecuencias.
4. Verifica que la base de datos configurada sea la correcta y haz una copia de seguridad si contiene informacion. Luego ejecuta `php artisan migrate`.
5. Compila los recursos con `npm run build`, o usa `npm run dev` durante el desarrollo.

Los archivos de imagen se guardan en `public/uploads` y `public/perfiles`; ambos directorios deben existir y permitir escritura.

## Pruebas

Las pruebas usan SQLite en memoria y necesitan la extension `pdo_sqlite`. No utilizan la base de datos configurada en `.env`; si existe configuracion cacheada incompatible, las pruebas se detienen.

```powershell
php -d extension=pdo_sqlite vendor\phpunit\phpunit\phpunit
```

Si `pdo_sqlite` ya esta habilitada en PHP, tambien puedes ejecutar `php vendor\phpunit\phpunit\phpunit`.

No uses `migrate:fresh` ni otros comandos destructivos sobre una base de datos que contenga informacion.
