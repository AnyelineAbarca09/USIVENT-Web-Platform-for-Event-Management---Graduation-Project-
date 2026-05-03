<?php
session_start();

echo "<h2>DEBUG CREAR EVENTO</h2>";

// Mostrar qué viene en la petición
echo "<h3>POST data:</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h3>FILES data:</h3>";
echo "<pre>";
print_r($_FILES);
echo "</pre>";

// Verificar conexión
require_once __DIR__ . '/../app/db/connection.php';

try {
    $pdo = (new Connection())->connect();
    echo "<h3>✓ Conexión a BD: OK</h3>";
    
    // Verificar tabla eventos
    $stmt = $pdo->query("DESCRIBE eventos");
    echo "<h3>Estructura tabla eventos:</h3>";
    echo "<pre>";
    while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
        echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Null'] . " | " . $row['Key'] . "\n";
    }
    echo "</pre>";
    
} catch (\Exception $e) {
    echo "<h3>✗ Error conexión: " . $e->getMessage() . "</h3>";
}

echo "<h3>Directorio de trabajo:</h3>";
echo __DIR__;

echo "<h3>Carpeta de uploads:</h3>";
$carpeta = __DIR__ . '/uploads/eventos/';
echo $carpeta;
if (is_dir($carpeta)) {
    echo " ✓ Existe";
} else {
    echo " ✗ No existe";
}
?>
