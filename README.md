# INCIDEX · Gestión de Formatos Minedu (CERTUS)

Aplicación web responsive para registrar, monitorear y reportar las incidencias de los consultores externos del área de Contenidos de CERTUS.

## Requisitos
- PHP 8.1 o superior
- MySQL 8.0 / MariaDB (XAMPP o Laragon)

## Instalación local
1. Importa `database/incidex_db.sql` en phpMyAdmin o MySQL.
2. Verifica las credenciales de conexión en `config/database.php`.
3. Inicia el servidor local dentro de la carpeta `incidex`:
   ```bash
   php -S localhost:8000