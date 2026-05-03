<?php
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Controller/expositorController.php';
require_once __DIR__ . '/../app/Models/expositorModel.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Método no permitido.';
    exit;
}

// 1. Datos básicos del formulario
$id            = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nombre        = trim($_POST['nombre'] ?? '');
$cargo         = trim($_POST['cargo'] ?? '');
$organizacion  = trim($_POST['organizacion'] ?? '');
$email         = trim($_POST['email'] ?? '');
$bio           = trim($_POST['bio'] ?? '');
$estado        = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;
$fotoActual    = trim($_POST['foto_url_actual'] ?? ''); // lo que viene oculto desde el form

if ($id <= 0) {
    echo 'ID de expositor inválido.';
    exit;
}

// 2. Lógica para la foto / archivo
$rutaFoto = $fotoActual; // por defecto mantenemos la existente

if (isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['imagen_portada']['error'] === UPLOAD_ERR_OK) {

        $nombreOriginal = $_FILES['imagen_portada']['name'];
        $tmpName        = $_FILES['imagen_portada']['tmp_name'];

        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        // Permitimos imágenes y algunos documentos (ajustá a tu gusto)
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'doc', 'docx'];

        if (!in_array($ext, $permitidas)) {
            header('Location: expositor_editar.php?id=' . $id . '&error=FormatoArchivoNoValido');
            exit;
        }

        // Nombre único para evitar choques
        $nombreUnico = uniqid('expo_', true) . '.' . $ext;

        // Carpeta dentro de /public
        $carpetaRel = '/uploads/expositores/';
        $carpetaAbs = __DIR__ . $carpetaRel; // __DIR__ aquí es /public

        if (!is_dir($carpetaAbs)) {
            if (!@mkdir($carpetaAbs, 0775, true)) {
                error_log('No se pudo crear directorio de uploads de expositores: ' . $carpetaAbs);
                header('Location: expositor_editar.php?id=' . $id . '&error=ErrorCarpetaUploads');
                exit;
            }
        }

        $destinoAbs = $carpetaAbs . $nombreUnico;
        $destinoRel = $carpetaRel . $nombreUnico;

        if (!move_uploaded_file($tmpName, $destinoAbs)) {
            error_log('Error al mover archivo: ' . $tmpName . ' a ' . $destinoAbs);
            header('Location: expositor_editar.php?id=' . $id . '&error=ErrorSubiendoArchivo');
            exit;
        }

        // Si todo salió bien, actualizamos la ruta
        $rutaFoto = $destinoRel;
    } else {
        header('Location: expositor_editar.php?id=' . $id . '&error=ErrorArchivo');
        exit;
    }
}

// 3. Armar el objeto Expositor y actualizar en DB
$expositor = new Expositor();
$expositor->setId($id);
$expositor->setNombre($nombre);
$expositor->setCargo($cargo);
$expositor->setOrganizacion($organizacion);
$expositor->setEmail($email);
$expositor->setBio($bio);
$expositor->setFotoUrl($rutaFoto);
$expositor->setEstado($estado);

$controller = new ExpositorController();
$ok = $controller->update($expositor);

if ($ok) {
    header('Location: expositores_index.php?updated=1');
    exit;
} else {
    echo 'Error al actualizar el expositor.';
}