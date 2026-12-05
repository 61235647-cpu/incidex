<?php
require_once __DIR__ . '/../models/ConsultorModel.php';
require_once __DIR__ . '/../includes/auth_guard.php';

class ConsultorController
{
    private ConsultorModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new ConsultorModel($pdo);
    }

    public function manejarPost(): void
    {
        requerirPermiso(puedeGestionarCatalogos(), 'Solo el Jefe de Contenidos puede gestionar consultores.');
        $accion = $_POST['accion'] ?? '';

        try {
            if ($accion === 'crear') {
                if (trim($_POST['nombre'] ?? '') === '' || trim($_POST['correo'] ?? '') === '') {
                    throw new RuntimeException('Nombre y correo del consultor son obligatorios.');
                }
                $this->model->crear($_POST);
                $_SESSION['flash_ok'] = 'Consultor registrado correctamente.';
            } elseif ($accion === 'editar') {
                $id = (int) ($_POST['id'] ?? 0);
                $this->model->actualizar($id, $_POST);
                $_SESSION['flash_ok'] = 'Datos del consultor actualizados.';
            } elseif ($accion === 'estado') {
                $id = (int) ($_POST['id'] ?? 0);
                $nuevoEstado = ($_POST['estado'] ?? '') === 'Activo' ? 'Inactivo' : 'Activo';
                $this->model->cambiarEstado($id, $nuevoEstado);
                $_SESSION['flash_ok'] = 'Estado del consultor actualizado.';
            }
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Error al procesar consultor: ' . $e->getMessage();
        }

        header('Location: index.php?page=consultores');
        exit;
    }

    public function obtenerVista(): array
    {
        $q = trim($_GET['q'] ?? '');
        $estado = trim($_GET['estado'] ?? '');
        return [
            'consultores' => $this->model->listar($q, $estado),
            'filtros' => ['q' => $q, 'estado' => $estado],
        ];
    }
}