<?php
class ConsultorModel
{
    public function __construct(private PDO $pdo) {}

    public function listar(string $busqueda = '', string $estado = ''): array
    {
        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM disenos d WHERE d.consultor_id = c.id) AS total_disenos,
                       (SELECT COUNT(*) FROM incidencias i WHERE i.consultor_id = c.id AND i.estado <> 'Cerrada') AS incidencias_activas
                FROM consultores c
                WHERE 1=1";
        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (c.nombre LIKE :q1 OR c.correo LIKE :q2 OR c.especialidad LIKE :q3)";
            $like = '%' . $busqueda . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }
        if ($estado !== '') {
            $sql .= " AND c.estado = :estado";
            $params['estado'] = $estado;
        }

        $sql .= " ORDER BY c.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listarActivos(): array
    {
        return $this->pdo->query("SELECT id, nombre, especialidad FROM consultores WHERE estado = 'Activo' ORDER BY nombre ASC")->fetchAll();
    }

    public function crear(array $data): bool
    {
        $sql = "INSERT INTO consultores (nombre, correo, especialidad, estado, fecha_registro)
                VALUES (:nombre, :correo, :especialidad, :estado, :fecha_registro)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nombre' => trim($data['nombre']),
            'correo' => strtolower(trim($data['correo'])),
            'especialidad' => trim($data['especialidad']),
            'estado' => $data['estado'] ?? 'Activo',
            'fecha_registro' => $data['fecha_registro'] ?: date('Y-m-d'),
        ]);
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = "UPDATE consultores
                SET nombre = :nombre, correo = :correo, especialidad = :especialidad, estado = :estado
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'nombre' => trim($data['nombre']),
            'correo' => strtolower(trim($data['correo'])),
            'especialidad' => trim($data['especialidad']),
            'estado' => $data['estado'] ?? 'Activo',
        ]);
    }

    public function cambiarEstado(int $id, string $estado): bool
    {
        $stmt = $this->pdo->prepare("UPDATE consultores SET estado = :estado WHERE id = :id");
        return $stmt->execute(['id' => $id, 'estado' => $estado]);
    }
}