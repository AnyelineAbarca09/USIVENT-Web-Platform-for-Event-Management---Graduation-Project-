<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/db/connection.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

// SOLO POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Petición inválida.";
    header("Location: expositores_index.php");
    exit;
}

// Validar IDs
if (!isset($_POST['ids']) || !is_array($_POST['ids']) || count($_POST['ids']) === 0) {
    $_SESSION['error'] = "No se seleccionó ningún expositor.";
    header("Location: expositores_index.php");
    exit;
}

// Limpiar IDs
$ids = array_map('intval', $_POST['ids']);
$ids = array_filter($ids);

if (empty($ids)) {
    $_SESSION['error'] = "No hay IDs válidos.";
    header("Location: expositores_index.php");
    exit;
}

try {
    $db = (new Connection())->connect();

    // (?, ?, ?, ...)
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    // DESACTIVAR (NO borrar físicamente)
    $sql = "UPDATE expositores SET estado = 0 WHERE id IN ($placeholders)";
    $stmt = $db->prepare($sql);

    if ($stmt->execute($ids)) {
        $_SESSION['success'] = "Se desactivaron " . count($ids) . " expositor(es) correctamente.";
    } else {
        $_SESSION['error'] = "No se pudieron desactivar los expositores seleccionados.";
    }

} catch (Throwable $e) {
    $_SESSION['error'] = "Error interno: " . $e->getMessage();
}

// REDIRIGIR
header("Location: expositores_index.php");
exit;
