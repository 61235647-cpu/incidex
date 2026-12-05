<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth_guard.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ConsultorController.php';
require_once __DIR__ . '/controllers/DisenoController.php';
require_once __DIR__ . '/controllers/IncidenciaController.php';
require_once __DIR__ . '/controllers/ReporteController.php';

$page = $_GET['page'] ?? (estaAutenticado() ? 'dashboard' : 'login');

if ($page === 'login') {
    if (estaAutenticado()) {
        header('Location: index.php?page=dashboard');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $auth = new AuthController($pdo);
        $res = $auth->login($_POST['correo'] ?? '', $_POST['password'] ?? '');
        if ($res['ok']) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $_SESSION['login_error'] = $res['error'];
        header('Location: index.php?page=login');
        exit;
    }
    require __DIR__ . '/views/auth/login.php';
    exit;
}

requerirLogin();

switch ($page) {
    case 'consultores':
        $ctrl = new ConsultorController($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->manejarPost();
        }
        extract($ctrl->obtenerVista());
        require __DIR__ . '/views/consultores/index.php';
        break;

    case 'disenos':
        $ctrl = new DisenoController($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->manejarPost();
        }
        extract($ctrl->obtenerVista());
        require __DIR__ . '/views/disenos/index.php';
        break;

    case 'incidencias':
        $ctrl = new IncidenciaController($pdo);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->manejarPost();
        }
        extract($ctrl->obtenerVista());
        require __DIR__ . '/views/incidencias/index.php';
        break;

    case 'reportes':
        $ctrl = new ReporteController($pdo);
        if (($_GET['export'] ?? '') === 'csv') {
            $ctrl->exportarCsv();
        }
        extract($ctrl->obtenerVistaReportes());
        require __DIR__ . '/views/reportes/index.php';
        break;

    case 'dashboard':
    default:
        $ctrl = new ReporteController($pdo);
        extract($ctrl->obtenerVistaDashboard());
        require __DIR__ . '/views/dashboard/index.php';
        break;
}