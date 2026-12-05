<?php
date_default_timezone_set('America/Lima');

define('APP_NAME', 'INCIDEX');
define('APP_SUBTITLE', 'CERTUS · Gestión de Formatos Minedu');
define('DOMINIO_INSTITUCIONAL', '@certus.edu.pe');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}