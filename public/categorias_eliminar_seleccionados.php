<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Models/categoriaModel.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


// Validar método
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: categorias_views.php");
    exit;
}

// Validar selección
if (!isset($_POST["ids"]) || empty($_POST["ids"])) {
    $_SESSION["error"] = "No seleccionaste ninguna categoría.";
    header("Location: categorias_views.php");
    exit;
}

$ids = $_POST["ids"];

try {
    $categoriaModel = new Categoria();

    foreach ($ids as $id) {
        $categoriaModel->cambiarEstadoMultiple($id, 0);
    }

    $_SESSION["success"] = "Categorías desactivadas correctamente.";

} catch (Throwable $e) {
    $_SESSION["error"] = "Error interno: " . $e->getMessage();
}

header("Location: categorias_views.php");
exit;
?>
