<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/db/connection.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Petición inválida.";
    header("Location: principal_eventos.php");
    exit;
}

// Validar selección
if (!isset($_POST['ids']) || !is_array($_POST['ids']) || count($_POST['ids']) === 0) {
    $_SESSION['error'] = "No se seleccionó ningún evento.";
    header("Location: principal_eventos.php");
    exit;
}

// Limpiar IDs
$ids = array_map('intval', $_POST['ids']);
$ids = array_filter($ids);

if (empty($ids)) {
    $_SESSION['error'] = "No hay IDs válidos.";
    header("Location: principal_eventos.php");
    exit;
}

try {
    $db = (new Connection())->connect();

    // (?, ?, ?, ...)
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "UPDATE eventos SET estado = 0 WHERE id IN ($placeholders)";
    $stmt = $db->prepare($sql);

    if ($stmt->execute($ids)) {
        $_SESSION['success'] = "Se desactivaron " . count($ids) . " evento(s) correctamente.";
    } else {
        $_SESSION['error'] = "No se pudieron desactivar los eventos seleccionados.";
    }

} catch (Throwable $e) {
    $_SESSION['error'] = "Error interno: " . $e->getMessage();
}

header("Location: principal_eventos.php");
exit;
