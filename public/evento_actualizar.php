<?php
session_start();
require_once __DIR__ . '/../app/db/connection.php';
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


// Validar método
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// Validar ID
if (!isset($_POST["id"]) || empty($_POST["id"])) {
    die("ID del evento no válido.");
}

$id = intval($_POST["id"]);

// Datos del formulario
$titulo              = trim($_POST["titulo"]             ?? "");
$descripcion         = trim($_POST["descripcion"]        ?? "");
$contenido_html      = trim($_POST["contenido_html"]     ?? "");
$modalidad           = trim($_POST["modalidad"]          ?? "");
$fecha_inicio_raw    = $_POST["fecha_hora_inicio"]       ?? "";
$fecha_final_raw     = $_POST["fecha_hora_final"]        ?? "";
$lugar               = trim($_POST["lugar"]              ?? "");
$mensaje_bienvenida  = trim($_POST["mensaje_bienvenida"] ?? "");

// Expositores seleccionados (puede venir vacío)
$expositores = [];
if (isset($_POST["expositores"]) && is_array($_POST["expositores"])) {
    foreach ($_POST["expositores"] as $expId) {
        $expId = (int) $expId;
        if ($expId > 0) {
            $expositores[] = $expId;
        }
    }
}

// Validación mínima
if ($titulo === "" || $fecha_inicio_raw === "") {
    $_SESSION["error"] = "Debe ingresar un título y la fecha de inicio.";
    header("Location: evento_editar.php?id=" . $id);
    exit;
}

// Convertir fechas al formato SQL correcto
$fecha_inicio_sql = date("Y-m-d H:i:s", strtotime($fecha_inicio_raw));
$fecha_final_sql  = $fecha_final_raw ? date("Y-m-d H:i:s", strtotime($fecha_final_raw)) : null;

// Obtener conexión real
$db = (new Connection())->connect();

// ACTUALIZAR EVENTO + EXPOSITORES
try {

    // Todo en una transacción para que quede consistente
    $db->beginTransaction();

    // 1) Actualizar tabla eventos
    $sql = "
        UPDATE eventos
        SET 
            titulo = :titulo,
            descripcion = :descripcion,
            contenido_html = :contenido_html,
            modalidad = :modalidad,
            fecha_hora_inicio = :fecha_inicio,
            fecha_hora_final = :fecha_final,
            lugar = :lugar,
            mensaje_bienvenida = :mensaje_bienvenida
        WHERE id = :id
        LIMIT 1
    ";

    $stmt = $db->prepare($sql);

    $stmt->bindValue(":titulo", $titulo);
    $stmt->bindValue(":descripcion", $descripcion);
    $stmt->bindValue(":contenido_html", $contenido_html);
    $stmt->bindValue(":modalidad", $modalidad);
    $stmt->bindValue(":fecha_inicio", $fecha_inicio_sql);
    $stmt->bindValue(":fecha_final", $fecha_final_sql);
    $stmt->bindValue(":lugar", $lugar);
    $stmt->bindValue(":mensaje_bienvenida", $mensaje_bienvenida);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    // 2) Actualizar tabla eventos_expositores
    //    Primero borramos los que tenía el evento
    $sqlDel = "DELETE FROM eventos_expositores WHERE evento_id = :evento_id";
    $stmtDel = $db->prepare($sqlDel);
    $stmtDel->execute([":evento_id" => $id]);

    //    Luego insertamos los seleccionados (si hay)
    if (!empty($expositores)) {
        $sqlIns = "INSERT INTO eventos_expositores (evento_id, expositor_id) 
                   VALUES (:evento_id, :expositor_id)";
        $stmtIns = $db->prepare($sqlIns);

        foreach ($expositores as $expId) {
            $stmtIns->execute([
                ":evento_id"    => $id,
                ":expositor_id" => $expId,
            ]);
        }
    }

    // 3) Confirmar transacción
    $db->commit();

    $_SESSION["success"] = "Evento actualizado correctamente.";

} catch (Throwable $e) {

    if ($db->inTransaction()) {
        $db->rollBack();
    }

    $_SESSION["error"] = "Error al actualizar el evento: " . $e->getMessage();
}

// Redirigir
header("Location: principal_eventos.php");
exit;