<?php
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Controller/expositorController.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: expositores_index.php?error=1');
    exit;
}

$controller = new ExpositorController();
$ok = $controller->delete($id);

if ($ok) {
    header('Location: expositores_index.php?deleted=1');
    exit;
} else {
    header('Location: expositores_index.php?error=1');
    exit;
}
