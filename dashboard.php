<?php
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';

function contar($conexion, $estado = null) {
    if ($estado === null) {
        $resultado = $conexion->query("SELECT COUNT(*) AS total FROM incidencias");
    } else {
        $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM incidencias WHERE estado = ?");
        $stmt->bind_param("s", $estado);
        $stmt->execute();
        $resultado = $stmt->get_result();
    }
    return (int)($resultado->fetch_assoc()['total'] ?? 0);
}

$total = contar($conexion);
$abiertas = contar($conexion, 'Abierta');
$cerradas = contar($conexion, 'Cerrada');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal | INCIDEX</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <?php include __DIR__ . '/includes/menu.php'; ?>
    <main class="contenido">
        <h1>Panel principal</h1>
        <p>Bienvenido/a, <?= htmlspecialchars($_SESSION['nombre']) ?>.</p>
        <section class="tarjetas">
            <article class="tarjeta"><span>Total de incidencias</span><strong><?= $total ?></strong></article>
            <article class="tarjeta"><span>Incidencias abiertas</span><strong><?= $abiertas ?></strong></article>
            <article class="tarjeta"><span>Incidencias cerradas</span><strong><?= $cerradas ?></strong></article>
        </section>
        <section class="panel">
            <h2>Resumen</h2>
            <p>Desde el menú puedes administrar consultores, diseños, incidencias y reportes.</p>
        </section>
    </main>
</body>
</html>
