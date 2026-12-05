<?php
require_once __DIR__ . '/auth_guard.php';
requerirLogin();

$usuarioActual = $_SESSION['usuario'];
$paginaActual = $_GET['page'] ?? 'dashboard';
$flashOk = $_SESSION['flash_ok'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

$iniciales = '';
foreach (explode(' ', trim($usuarioActual['nombre'])) as $parte) {
    if ($parte !== '') {
        $iniciales .= mb_strtoupper(mb_substr($parte, 0, 1));
    }
}
$iniciales = mb_substr($iniciales, 0, 2) ?: 'US';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina ?? 'Panel') ?> · <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="app-body">
    <div class="app-shell">
        <?php require __DIR__ . '/sidebar.php'; ?>

        <div class="app-main">
            <header class="topbar">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir menú">&#9776;</button>
                <div class="topbar-title">
                    <span class="eyebrow"><?= htmlspecialchars($subtituloPagina ?? 'GESTIÓN ACADÉMICA') ?></span>
                    <h1><?= htmlspecialchars($tituloPagina ?? 'Dashboard') ?></h1>
                </div>
                <div class="user-chip">
                    <div class="avatar"><?= htmlspecialchars($iniciales) ?></div>
                    <div class="user-meta">
                        <strong><?= htmlspecialchars($usuarioActual['nombre']) ?></strong>
                        <span><?= htmlspecialchars($usuarioActual['rol']) ?></span>
                    </div>
                </div>
            </header>

            <main class="content-area">
                <?php if ($flashOk): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($flashOk) ?></div>
                <?php endif; ?>
                <?php if ($flashError): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
                <?php endif; ?>