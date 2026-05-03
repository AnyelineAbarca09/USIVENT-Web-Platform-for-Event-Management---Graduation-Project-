<?php
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Models/categoriaModel.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


// Validación de envío
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

$id = intval($_POST["id"]);
$nombre = trim($_POST["nombre"]);
$descripcion = trim($_POST["descripcion"]);
$contenido_html = trim($_POST["contenido_html"]);
$estado = isset($_POST["estado"]) ? 1 : 0;

// Instanciar modelo
$categoria = new Categoria();
$categoria->setId($id);
$categoria->setNombre($nombre);
$categoria->setDescripcion($descripcion);
$categoria->setContenidoHtml($contenido_html);
$categoria->setEstado($estado);

// Ejecutar actualización
if ($categoria->actualizar()) {
    // REDIRIGIR DESPUÉS DE ACTUALIZAR
    header("Location: categorias_views.php");
    exit;
} else {
    echo "Error al actualizar la categoría.";
}
