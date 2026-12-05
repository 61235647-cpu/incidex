<?php
$errorLogin = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-body">
    <main class="auth-layout">
        <section class="auth-brand">
            <div class="brand-badge">INCIDEX · CERTUS</div>
            <h1>Mejores contenidos.<br><span>Mejores resultados.</span></h1>
            <p>Centraliza el seguimiento de incidencias y toma decisiones con información clara y oportuna.</p>
            <div class="auth-stat">
                <strong>100%</strong>
                <span>Trazabilidad en cada diseño instruccional</span>
            </div>
        </section>

        <section class="auth-card">
            <span class="eyebrow">BIENVENIDO A INCIDEX</span>
            <h2>Iniciar sesión</h2>
            <p class="muted">Ingresa con tus credenciales institucionales.</p>

            <?php if ($errorLogin): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errorLogin) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=login" class="form-stack">
                <div class="form-group">
                    <label for="correo">Correo institucional</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        placeholder="nombre@certus.edu.pe"
                        required
                        autocomplete="username"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">Ingresar &rsaquo;</button>
            </form>

            <p class="auth-note">Acceso exclusivo para personal autorizado de CERTUS (@certus.edu.pe)</p>
        </section>
    </main>
</body>
</html>