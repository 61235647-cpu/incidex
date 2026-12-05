<?php
class IncidenciaModel
{
    public function __construct(private PDO $pdo) {}

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT i.*, c.nombre AS consultor_nombre, d.codigo AS diseno_codigo,
                       d.nombre_diseno, u.nombre AS registrado_por
                FROM incidencias i
                INNER JOIN consultores c ON c.id = i.consultor_id
                INNER JOIN disenos d ON d.id = i.diseno_id
                INNER JOIN usuarios u ON u.id = i.usuario_id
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
        if (!empty($filtros['gravedad'])) {
            $sql .= " AND i.gravedad = :gravedad";
            $params['gravedad'] = $filtros['gravedad'];
        }
        if (!empty($filtros['q'])) {
            $sql .= " AND (i.descripcion LIKE :q1 OR c.nombre LIKE :q2 OR d.codigo LIKE :q3)";
            $like = '%' . $filtros['q'] . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        $sql .= " ORDER BY i.fecha DESC, i.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function crear(array $data, int $usuarioId): bool
    {
        $estado = $data['estado'] ?? 'Abierta';
        $fechaCierre = $estado === 'Cerrada' ? date('Y-m-d') : null;

        $sql = "INSERT INTO incidencias
                (consultor_id, diseno_id, usuario_id, fecha, tipo, gravedad, descripcion, estado, dias_retraso, fecha_cierre)
                VALUES
                (:consultor_id, :diseno_id, :usuario_id, :fecha, :tipo, :gravedad, :descripcion, :estado, :dias_retraso, :fecha_cierre)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consultor_id' => (int) $data['consultor_id'],
            'diseno_id' => (int) $data['diseno_id'],
            'usuario_id' => $usuarioId,
            'fecha' => $data['fecha'],
            'tipo' => $data['tipo'],
            'gravedad' => $data['gravedad'],
            'descripcion' => trim($data['descripcion']),
            'estado' => $estado,
            'dias_retraso' => max(0, (int) ($data['dias_retraso'] ?? 0)),
            'fecha_cierre' => $fechaCierre,
        ]);
    }

    public function actualizar(int $id, array $data): bool
    {
        $estado = $data['estado'] ?? 'Abierta';
        $fechaCierre = $estado === 'Cerrada' ? ($data['fecha_cierre'] ?: date('Y-m-d')) : null;

        $sql = "UPDATE incidencias
                SET consultor_id = :consultor_id,
                    diseno_id = :diseno_id,
                    fecha = :fecha,
                    tipo = :tipo,
                    gravedad = :gravedad,
                    descripcion = :descripcion,
                    estado = :estado,
                    dias_retraso = :dias_retraso,
                    fecha_cierre = :fecha_cierre
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'consultor_id' => (int) $data['consultor_id'],
            'diseno_id' => (int) $data['diseno_id'],
            'fecha' => $data['fecha'],
            'tipo' => $data['tipo'],
            'gravedad' => $data['gravedad'],
            'descripcion' => trim($data['descripcion']),
            'estado' => $estado,
            'dias_retraso' => max(0, (int) ($data['dias_retraso'] ?? 0)),
            'fecha_cierre' => $fechaCierre,
        ]);
    }
}