<?php
// Script de diagnóstico: muestra la conexión y el número de filas en la tabla `categorias`.
require_once __DIR__ . '/../app/db/connection.php';

try {
    $db = (new Connection())->connect();
    echo "Conexión: OK<br>";

    $stmt = $db->query("SELECT COUNT(*) AS cnt FROM categorias");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $count = $row['cnt'] ?? 0;
    echo "Filas en categorias: " . htmlspecialchars($count) . "<br>\n";

    echo "Últimos 5 registros (si existen):<br>";
    // seleccionar columnas existentes en la tabla categorias
    $stmt2 = $db->query("SELECT id, nombre, descripcion, contenido_html, estado FROM categorias ORDER BY id DESC LIMIT 5");
    $rows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) {
        echo "(no hay filas)";
    } else {
        echo '<pre>' . htmlspecialchars(print_r($rows, true)) . '</pre>';
    }
} catch (Throwable $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
