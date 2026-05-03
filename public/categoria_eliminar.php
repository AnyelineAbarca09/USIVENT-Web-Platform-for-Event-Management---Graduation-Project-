<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


// Validar parámetro ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de categoría inválido.";
    header("Location: categorias_views.php");
    exit;
}

$id = intval($_GET['id']);

try {
    require_once __DIR__ . '/../app/Models/categoriaModel.php';
    $categoria = new Categoria();

    // Verificar si existe
    $categoriaEncontrada = $categoria->obtenerPorId($id);
    if (!$categoriaEncontrada) {
        $_SESSION['error'] = "La categoría no existe.";
        header("Location: categorias_views.php");
        exit;
    }

    // Cambiar a estado INACTIVO
    $categoria->setId($id);
    $resultado = $categoria->cambiarEstado(0);

    if ($resultado) {
        $_SESSION['success'] = "Categoría desactivada correctamente.";
    } else {
        $_SESSION['error'] = "No se pudo desactivar la categoría.";
    }

} catch (Throwable $e) {
    $_SESSION['error'] = "Error interno: " . $e->getMessage();
}

// Redirige a la vista
header("Location: categorias_views.php");
exit;
