<?php

require_once __DIR__ . '/../db/connection.php';

class Evento
{
    /** @var PDO */
    private $pdo;

    public function __construct()
    {
        $this->pdo = (new Connection())->connect();
    }

    /**
     * Obtener próximos eventos activos
     */
    public function obtenerProximos(?int $limite = null): array
    {
        $sql = "
            SELECT 
                e.id,
                e.titulo,
                e.descripcion,
                e.modalidad,
                e.fecha_hora_inicio,
                e.lugar,
                e.estado,
                img.url_imagen AS imagen_portada
            FROM eventos e
            LEFT JOIN imagenes img
                ON img.evento_id = e.id
            AND img.enum_tipo = 'portada'
            AND img.estado = 1
            WHERE e.estado = 1
            AND e.fecha_hora_inicio >= NOW()
            ORDER BY e.fecha_hora_inicio ASC
        ";

        if (!is_null($limite)) {
            $sql .= " LIMIT :limite";
        }

        $stmt = $this->pdo->prepare($sql);

        if (!is_null($limite)) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Obtener un evento por ID
     */
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT * FROM eventos WHERE id = :id LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        $evento = $stmt->fetch(PDO::FETCH_ASSOC);
        return $evento ?: null;
    }

    /**
     * Buscar eventos por texto
     */
    public function buscar(string $texto): array
    {
        $sql = "SELECT *
                FROM eventos
                WHERE estado = 1
                AND (
                    titulo LIKE ?
                    OR descripcion LIKE ?
                    OR contenido_html LIKE ?
                )
                ORDER BY fecha_hora_inicio DESC";

        $stmt = $this->pdo->prepare($sql);

        $like = '%' . $texto . '%';

        // Hay 3 "?" en el SQL → pasamos 3 parámetros en el mismo orden
        $stmt->execute([$like, $like, $like]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
