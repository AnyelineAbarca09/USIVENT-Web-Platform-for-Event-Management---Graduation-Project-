<?php
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Controller/categoriaController.php';
require_once __DIR__ . '/../app/Models/categoriaModel.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Obtener datos del formulario
    $nombre = $_POST["nombre"] ?? "";
    $descripcion = $_POST["descripcion"] ?? "";
    $contenido_html = $_POST["contenido_html"] ?? "";
    $estado = isset($_POST["estado"]) ? 1 : 0;

    // Validación simple
    if (empty($nombre)) {
        die("El nombre es obligatorio.");
    }

    // Crear objeto categoría
    $categoria = new Categoria();
    $categoria->setNombre($nombre);
    $categoria->setDescripcion($descripcion);
    $categoria->setContenidoHtml($contenido_html); // puede ser vacío
    $categoria->setEstado($estado);

    // Guardar a través del controlador
    $controller = new CategoriaController();
    $resultado = $controller->create($categoria);

    if ($resultado) {
        // Redirigir al dashboard o lista de categorías
        header("Location: categorias_views.php?success=1");
        exit;
    } else {
        echo "Error: No se pudo guardar la categoría.";
    }
} else {
    echo "Método no permitido.";
}
?>
