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
    $_SESSION['error'] = "ID de evento inválido.";
    header("Location: eventos_views.php");
    exit;
}

$id = intval($_GET['id']);

try {
    require_once __DIR__ . '/../app/Models/eventoModel.php';
    require_once __DIR__ . '/../app/db/connection.php';

    $eventoModel = new Evento();
    $db = (new Connection())->connect();

    // Verificar si existe
    $evento = $eventoModel->obtenerPorId($id);

    if (!$evento) {
        $_SESSION['error'] = "El evento no existe.";
        header("Location: principal_eventos.php");
        exit;
    }

    // Desactivar (estado = 0)
    $sql = "UPDATE eventos SET estado = 0 WHERE id = :id LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Evento desactivado correctamente.";
    } else {
        $_SESSION['error'] = "No se pudo desactivar el evento.";
    }

} catch (Throwable $e) {
    $_SESSION['error'] = "Error interno: " . $e->getMessage();
}

// Redirige a la vista
header("Location: principal_eventos.php");
exit;
