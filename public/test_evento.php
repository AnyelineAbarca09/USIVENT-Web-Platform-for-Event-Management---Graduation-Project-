<?php
session_start();

echo "<h2>TEST CREAR EVENTO</h2>";

require_once __DIR__ . '/../app/db/connection.php';

$pdo = (new Connection())->connect();

// Prueba 1: Insertar evento simple sin imagen
echo "<h3>Prueba 1: Crear evento simple</h3>";

try {
    $sql = "INSERT INTO eventos 
            (creado_por, titulo, descripcion, modalidad, fecha_hora_inicio, estado)
            VALUES (NULL, 'Evento Test', 'Descripción de test', 'presencial', '2025-12-15 10:00:00', 1)";
    
    $pdo->exec($sql);
    $id = $pdo->lastInsertId();
    echo "✓ Evento creado con ID: $id<br>";
    
    // Insertar categoría
    echo "<h3>Prueba 2: Insertar categoría pivote</h3>";
    
    $sqlCat = "INSERT INTO eventos_categorias (evento_id, categoria_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sqlCat);
    $stmt->execute([$id, 1]);
    echo "✓ Categoría asignada<br>";
    
} catch (\PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Prueba 3: Verificar si la categoría 1 existe
echo "<h3>Prueba 3: Verificar categorías disponibles</h3>";

$stmt = $pdo->query("SELECT id, nombre FROM categorias WHERE estado = 1 LIMIT 5");
$cats = $stmt->fetchAll(\PDO::FETCH_ASSOC);

if (empty($cats)) {
    echo "⚠ No hay categorías activas en la BD<br>";
} else {
    echo "✓ Categorías encontradas:<br>";
    foreach ($cats as $cat) {
        echo "  - ID: " . $cat['id'] . " | Nombre: " . $cat['nombre'] . "<br>";
    }
}

echo "<h3><a href='crear_evento_view.php'>Volver a crear evento</a></h3>";
?>
