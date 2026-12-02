# Préstamos de Equipos y Sala de Cómputo (`prestamos-equipos`)

Aplicación web en Laravel para controlar préstamos de equipos y puestos en sala de cómputo, desarrollada como proyecto integrador aplicando los temas vistos en clase.

## Versiones reales del entorno
- **PHP:** `[pegar salida de php -v]`
- **Composer:** `[pegar salida de composer -V]`
- **Laravel:** `[pegar salida de php artisan --version]`
- **Git:** `[pegar salida de git --version]`
- **Base de datos:** MariaDB / MySQL vía XAMPP (`127.0.0.1:3306`)

## Requisitos
- XAMPP (Apache, MySQL/MariaDB, PHP en `C:\xampp\php` con extensiones `openssl`, `pdo_mysql`, `mbstring`, `fileinfo`, `zip` activas).
- Composer, Git y Visual Studio Code.

## Puesta en marcha local
1. Copiar `.env.example` a `.env` y configurar `DB_DATABASE=prestamos_equipos`.
2. Generar clave de aplicación:
   ```bash
   php artisan key:generate