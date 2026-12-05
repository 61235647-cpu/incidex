<?php
require_once __DIR__ . '/../models/IncidenciaModel.php';
require_once __DIR__ . '/../models/ConsultorModel.php';
require_once __DIR__ . '/../models/DisenoModel.php';
require_once __DIR__ . '/../includes/auth_guard.php';

class IncidenciaController
{
    private IncidenciaModel $model;
    private ConsultorModel $consultorModel;
    private DisenoModel $disenoModel;

    public function __construct(PDO $pdo)
    {
        $this->model = new IncidenciaModel($pdo);
        $this->consultorModel = new ConsultorModel($pdo);
        $this->disenoModel = new DisenoModel($pdo);
    }

    public function manejarPost(): void
    {
        requerirPermiso(puedeRegistrarOEditarIncidencias(), 'Tu perfil es de solo consulta y no puede registrar ni editar incidencias.');
        $accion = $_POST['accion'] ?? '';

        try {
            if (empty($_POST['consultor_id']) || empty($_POST['diseno_id']) || empty($_POST['fecha']) || trim($_POST['descripcion'] ?? '') === '') {
                throw new RuntimeException('Completa todos los campos obligatorios de la incidencia.');
            }

            if ($accion === 'crear') {
                $this->model->crear($_POST, (int) $_SESSION['usuario']['id']);
                $_SESSION['flash_ok'] = 'Incidencia registrada correctamente.';
            } elseif ($accion === 'editar') {
                $id = (int) ($_POST['id'] ?? 0);
                $this->model->actualizar($id, $_POST);
                $_SESSION['flash_ok'] = 'Incidencia actualizada correctamente.';
            }
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: index.php?page=incidencias');
        exit;
    }

    public function obtenerVista(): array
    {
        $filtros = [
            'fecha_desde' => trim($_GET['fecha_desde'] ?? ''),
            'fecha_hasta' => trim($_GET['fecha_hasta'] ?? ''),
            'consultor_id' => trim($_GET['consultor_id'] ?? ''),
            'diseno_id' => trim($_GET['diseno_id'] ?? ''),
            'estado' => trim($_GET['estado'] ?? ''),
            'gravedad' => trim($_GET['gravedad'] ?? ''),
            'q' => trim($_GET['q'] ?? ''),
        ];

        return [
            'incidencias' => $this->model->listar($filtros),
            'consultores' => $this->consultorModel->listar(),
            'disenos' => $this->disenoModel->listarTodosSimple(),
            'filtros' => $filtros,
        ];
    }
}