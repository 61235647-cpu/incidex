<?php
require_once __DIR__ . '/../config/config.php';

function estaAutenticado(): bool
{
    return !empty($_SESSION['usuario']) && !empty($_SESSION['usuario']['id']);
}

function requerirLogin(): void
{
    if (!estaAutenticado()) {
        header('Location: index.php?page=login');
        exit;
    }
}

function rolActual(): string
{
    return $_SESSION['usuario']['rol'] ?? '';
}

function puedeGestionarCatalogos(): bool
{
    return rolActual() === 'Jefe de Contenidos';
}

function puedeRegistrarOEditarIncidencias(): bool
{
    return in_array(rolActual(), ['Jefe de Contenidos', 'Coordinador de diseño'], true);
}

function requerirPermiso(bool $permitido, string $mensaje = 'No tienes permisos para realizar esta acción.'): void
{
    if (!$permitido) {
        $_SESSION['flash_error'] = $mensaje;
        header('Location: index.php?page=dashboard');
        exit;
    }
}