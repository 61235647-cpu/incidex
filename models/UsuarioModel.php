<?php
require_once __DIR__ . '/../config/database.php';

class UsuarioModel
{
    public function __construct(private PDO $pdo) {}

    public function buscarPorCorreoActivo(string $correo): ?array
    {
        $sql = "SELECT id, nombre, correo_institucional, password_hash, rol, estado
                FROM usuarios
                WHERE LOWER(correo_institucional) = LOWER(:correo)
                  AND estado = 'Activo'
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['correo' => trim($correo)]);
        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }
}