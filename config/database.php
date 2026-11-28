<?php
declare(strict_types=1);

/**
 * Conexión PDO para INCIDEX.
 * Define estas variables de entorno en tu servidor; no guardes contraseñas
 * reales dentro del repositorio.
 */
function getDatabaseConnection(): PDO
{
    $host = getenv('INCIDEX_DB_HOST') ?: '127.0.0.1';
    $database = getenv('INCIDEX_DB_NAME') ?: 'incidex';
    $username = getenv('INCIDEX_DB_USER') ?: 'root';
    $password = getenv('INCIDEX_DB_PASSWORD') ?: '';

    $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
