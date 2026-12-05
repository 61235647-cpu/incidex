<?php
require_once __DIR__ . '/../models/ReporteModel.php';
require_once __DIR__ . '/../models/ConsultorModel.php';
require_once __DIR__ . '/../models/DisenoModel.php';

class ReporteController
{
    private ReporteModel $model;
    private ConsultorModel $consultorModel;
    private DisenoModel $disenoModel;

    public function __construct(PDO $pdo)
    {
        $this->model = new ReporteModel($pdo);
        $this->consultorModel = new ConsultorModel($pdo);
        $this->disenoModel = new DisenoModel($pdo);
    }

    public function obtenerVistaDashboard(): array
    {
        return [
            'kpis' => $this->model->obtenerKpis(),
            'porTipo' => $this->model->contarPorTipo(),
            'porGravedad' => $this->model->contarPorGravedad(),
            'ranking' => $this->model->rankingConsultores(),
        ];
    }

    private function leerFiltros(): array
    {
        return [
            'fecha_desde' => trim($_GET['fecha_desde'] ?? ''),
            'fecha_hasta' => trim($_GET['fecha_hasta'] ?? ''),
            'consultor_id' => trim($_GET['consultor_id'] ?? ''),
            'diseno_id' => trim($_GET['diseno_id'] ?? ''),
            'estado' => trim($_GET['estado'] ?? ''),
        ];
    }

    public function obtenerVistaReportes(): array
    {
        $filtros = $this->leerFiltros();
        $registros = $this->model->filtrarIncidencias($filtros);

        $totalRetraso = 0;
        $abiertas = 0;
        foreach ($registros as $r) {
            $totalRetraso += (int) $r['dias_retraso'];
            if ($r['estado'] !== 'Cerrada') {
                $abiertas++;
            }
        }

        return [
            'registros' => $registros,
            'consultores' => $this->consultorModel->listar(),
            'disenos' => $this->disenoModel->listarTodosSimple(),
            'filtros' => $filtros,
            'resumen' => [
                'total' => count($registros),
                'activas' => $abiertas,
                'dias_retraso' => $totalRetraso,
            ],
        ];
    }

    public function exportarCsv(): void
    {
        $filtros = $this->leerFiltros();
        $registros = $this->model->filtrarIncidencias($filtros);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="reporte_incidex_' . date('Ymd_His') . '.csv"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 para Excel
        fputcsv($out, ['Fecha', 'Consultor', 'Codigo Diseno', 'Diseno Instruccional', 'Programa', 'Tipo', 'Gravedad', 'Estado', 'Dias Retraso', 'Descripcion']);

        foreach ($registros as $r) {
            fputcsv($out, [
                $r['fecha'],
                $r['consultor_nombre'],
                $r['diseno_codigo'],
                $r['nombre_diseno'],
                $r['programa'],
                $r['tipo'],
                $r['gravedad'],
                $r['estado'],
                $r['dias_retraso'],
                $r['descripcion'],
            ]);
        }
        fclose($out);
        exit;
    }
}