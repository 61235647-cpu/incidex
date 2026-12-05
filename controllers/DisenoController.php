<?php
require_once __DIR__ . '/../models/DisenoModel.php';
require_once __DIR__ . '/../models/ConsultorModel.php';
require_once __DIR__ . '/../includes/auth_guard.php';

class DisenoController
{
    private DisenoModel $model;
    private ConsultorModel $consultorModel;

    public function __construct(PDO $pdo)
    {
        $this->model = new DisenoModel($pdo);
        $this->consultorModel = new ConsultorModel($pdo);
    }

    public function manejarPost(): void
    {
        requerirPermiso(puedeGestionarCatalogos(), 'Solo el Jefe de Contenidos puede gestionar diseños.');
        $accion = $_POST['accion'] ?? '';

        try {
            if ($accion === 'crear') {
                if (trim($_POST['codigo'] ?? '') === '' || trim($_POST['nombre_diseno'] ?? '') === '') {
                    throw new RuntimeException('Código y nombre del diseño son obligatorios.');
                }
                $this->model->crear($_POST);
                $_SESSION['flash_ok'] = 'Diseño instruccional registrado.';
            } elseif ($accion === 'editar') {
                $id = (int) ($_POST['id'] ?? 0);
                $this->model->actualizar($id, $_POST);
                $_SESSION['flash_ok'] = 'Diseño instruccional actualizado.';
            }
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Error al procesar diseño: ' . $e->getMessage();
        }

        header('Location: index.php?page=disenos');
        exit;
    }

    public function obtenerVista(): array
    {
        $q = trim($_GET['q'] ?? '');
        $programa = trim($_GET['programa'] ?? '');
        $estado = trim($_GET['estado'] ?? '');

        return [
            'disenos' => $this->model->listar($q, $programa, $estado),
            'consultores' => $this->consultorModel->listarActivos(),
            'programas' => $this->model->listarProgramas(),
            'filtros' => ['q' => $q, 'programa' => $programa, 'estado' => $estado],
        ];
    }
}