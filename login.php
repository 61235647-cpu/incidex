<?php
session_start();
require_once __DIR__ . '/includes/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave = $_POST['clave'] ?? '';

    $sql = "SELECT id, nombre, correo, clave, rol FROM usuarios WHERE correo = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    if ($usuario && password_verify($clave, $usuario['clave'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | INCIDEX</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="pagina-login">
    <main class="login-contenedor">
        <section class="login-panel">
            <h1>INCIDEX</h1>
            <p class="subtitulo">Gestión de formatos e incidencias</p>
            <h2>Iniciar sesión</h2>
            <?php if ($error): ?>
                <p class="mensaje-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <label for="correo">Correo institucional</label>
                <input type="email" id="correo" name="correo" required>
                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" required>
                <button type="submit">Ingresar</button>
            </form>
            <p class="nota">Acceso para el equipo de gestión de contenidos.</p>
        </section>
    </main>
</body>
</html>
