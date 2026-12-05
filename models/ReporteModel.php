<?php
class ReporteModel
{
    public function __construct(private PDO $pdo) {}

    public function obtenerKpis(): array
    {
        $sql = "SELECT
                    SUM(CASE WHEN estado = 'Abierta' THEN 1 ELSE 0 END) AS abiertas,
                    SUM(CASE WHEN estado = 'En corrección' THEN 1 ELSE 0 END) AS en_correccion,
                    SUM(CASE WHEN estado = 'Cerrada' THEN 1 ELSE 0 END) AS cerradas,
                    COALESCE(SUM(dias_retraso), 0) AS dias_retraso,
                    COUNT(*) AS total
                FROM incidencias";
        $row = $this->pdo->query($sql)->fetch() ?: [];
        return [
            'abiertas' => (int) ($row['abiertas'] ?? 0),
            'en_correccion' => (int) ($row['en_correccion'] ?? 0),
            'cerradas' => (int) ($row['cerradas'] ?? 0),
            'dias_retraso' => (int) ($row['dias_retraso'] ?? 0),
            'total' => (int) ($row['total'] ?? 0),
        ];
    }

    public function contarPorTipo(): array
    {
        $sql = "SELECT tipo, COUNT(*) AS cantidad
                FROM incidencias
                GROUP BY tipo";
        $rows = $this->pdo->query($sql)->fetchAll();
        $mapa = ['Formato' => 0, 'Contenido' => 0, 'Plazo' => 0, 'Objetivos' => 0];
        foreach ($rows as $r) {
            $mapa[$r['tipo']] = (int) $r['cantidad'];
        }
        return $mapa;
    }

    public function contarPorGravedad(): array
    {
        $sql = "SELECT gravedad, COUNT(*) AS cantidad
                FROM incidencias
                GROUP BY gravedad";
        $rows = $this->pdo->query($sql)->fetchAll();
        $mapa = ['Alta' => 0, 'Media' => 0, 'Baja' => 0];
        foreach ($rows as $r) {
            $mapa[$r['gravedad']] = (int) $r['cantidad'];
        }
        return $mapa;
    }

    public function rankingConsultores(): array
    {
        $sql = "SELECT c.id, c.nombre, c.especialidad,
                       COUNT(i.id) AS total_incidencias,
                       SUM(CASE WHEN i.estado <> 'Cerrada' THEN 1 ELSE 0 END) AS activas,
                       COALESCE(SUM(i.dias_retraso), 0) AS dias_retraso
                FROM consultores c
                LEFT JOIN incidencias i ON i.consultor_id = c.id
                GROUP BY c.id, c.nombre, c.especialidad
                ORDER BY total_incidencias DESC, activas DESC, dias_retraso DESC, c.nombre ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function filtrarIncidencias(array $filtros = []): array
    {
        $sql = "SELECT i.*, c.nombre AS consultor_nombre, d.codigo AS diseno_codigo,
                       d.nombre_diseno, d.programa
                FROM incidencias i
                INNER JOIN consultores c ON c.id = i.consultor_id
                INNER JOIN disenos d ON d.id = i.diseno_id
                WHERE 1=1";
        $params = [];

        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND i.fecha >= :fecha_desde";
            $params['fecha_desde'] = $filtros['fecha_desde'];
        }
        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND i.fecha <= :fecha_hasta";
            $params['fecha_hasta'] = $filtros['fecha_hasta'];
        }
        if (!empty($filtros['consultor_id'])) {
            $sql .= " AND i.consultor_id = :consultor_id";
            $params['consultor_id'] = (int) $filtros['consultor_id'];
        }
        if (!empty($filtros['diseno_id'])) {
            $sql .= " AND i.diseno_id = :diseno_id";
            $params['diseno_id'] = (int) $filtros['diseno_id'];
        }
        if (!empty($filtros['estado'])) {
            $sql .= " AND i.estado = :estado";
            $params['estado'] = $filtros['estado'];
        }

        $sql .= " ORDER BY i.fecha DESC, i.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}