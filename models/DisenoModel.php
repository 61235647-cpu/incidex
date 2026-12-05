<?php
class DisenoModel
{
    public function __construct(private PDO $pdo) {}

    public function listar(string $busqueda = '', string $programa = '', string $estado = ''): array
    {
        $sql = "SELECT d.*, c.nombre AS consultor_nombre,
                       (SELECT COUNT(*) FROM incidencias i WHERE i.diseno_id = d.id) AS total_incidencias
                FROM disenos d
                INNER JOIN consultores c ON c.id = d.consultor_id
                WHERE 1=1";
        $params = [];

        if ($busqueda !== '') {
            $sql .= " AND (d.codigo LIKE :q1 OR d.nombre_diseno LIKE :q2 OR c.nombre LIKE :q3)";
            $like = '%' . $busqueda . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }
        if ($programa !== '') {
            $sql .= " AND d.programa = :programa";
            $params['programa'] = $programa;
        }
        if ($estado !== '') {
            $sql .= " AND d.estado = :estado";
            $params['estado'] = $estado;
        }

        $sql .= " ORDER BY d.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listarTodosSimple(): array
    {
        $sql = "SELECT d.id, d.codigo, d.nombre_diseno, d.consultor_id, c.nombre AS consultor_nombre
                FROM disenos d
                INNER JOIN consultores c ON c.id = d.consultor_id
                ORDER BY d.codigo ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function listarProgramas(): array
    {
        return $this->pdo->query("SELECT DISTINCT programa FROM disenos ORDER BY programa ASC")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function crear(array $data): bool
    {
        $sql = "INSERT INTO disenos (consultor_id, codigo, nombre_diseno, programa, fecha_entrega, estado)
                VALUES (:consultor_id, :codigo, :nombre_diseno, :programa, :fecha_entrega, :estado)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consultor_id' => (int) $data['consultor_id'],
            'codigo' => strtoupper(trim($data['codigo'])),
            'nombre_diseno' => trim($data['nombre_diseno']),
            'programa' => trim($data['programa']),
            'fecha_entrega' => $data['fecha_entrega'],
            'estado' => $data['estado'] ?? 'En revisión',
        ]);
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = "UPDATE disenos
                SET consultor_id = :consultor_id, codigo = :codigo, nombre_diseno = :nombre_diseno,
                    programa = :programa, fecha_entrega = :fecha_entrega, estado = :estado
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'consultor_id' => (int) $data['consultor_id'],
            'codigo' => strtoupper(trim($data['codigo'])),
            'nombre_diseno' => trim($data['nombre_diseno']),
            'programa' => trim($data['programa']),
            'fecha_entrega' => $data['fecha_entrega'],
            'estado' => $data['estado'] ?? 'En revisión',
        ]);
    }
}