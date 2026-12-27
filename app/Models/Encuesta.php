<?php

require_once __DIR__ . '/../../config/database.php';

class Encuesta
{
    private PDO $conexion;

    public function __construct()
    {
        global $conexion;
        $this->conexion = $conexion;
    }

    // Registrar una nueva reseña
    public function guardar(
        string $nombre,
        string $correo,
        int $calificacion,
        ?string $comentarios
    ): bool {

        $sql = "INSERT INTO encuestas_satisfaccion
                (nombre, correo, calificacion, comentarios)
                VALUES (:nombre, :correo, :calificacion, :comentarios)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':calificacion' => $calificacion,
            ':comentarios' => $comentarios
        ]);
    }

    // Comprobar si un correo ya está registrado
    public function existeCorreo(string $correo): bool
    {
        $sql = "SELECT COUNT(*) FROM encuestas_satisfaccion
                WHERE correo = :correo";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([
            ':correo' => $correo
        ]);

        return (int) $consulta->fetchColumn() > 0;
    }

    // Obtener todas las reseñas de la más reciente a la más antigua
    public function obtenerTodas(): array
    {
        $sql = "SELECT * FROM encuestas_satisfaccion
                ORDER BY fecha_registro DESC, id DESC";

        $consulta = $this->conexion->query($sql);

        return $consulta->fetchAll();
    }
}
