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
    echo "Método no permitido.";
    exit;
}

// 1. Campos de texto
$nombre       = trim($_POST['nombre'] ?? '');
$cargo        = trim($_POST['cargo'] ?? '');
$organizacion = trim($_POST['organizacion'] ?? '');
$email        = trim($_POST['email'] ?? '');
$bio          = trim($_POST['bio'] ?? '');
$estado       = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;

// Validación básica
if ($nombre === '') {
    // Podés redirigir con error en vez de die()
    die('El nombre es obligatorio.');
}

// 2. Manejo del archivo (opcional)
$rutaFoto = null;

if (isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['imagen_portada']['error'] === UPLOAD_ERR_OK) {

        $nombreOriginal = $_FILES['imagen_portada']['name'];
        $tmpName        = $_FILES['imagen_portada']['tmp_name'];

        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        // Permitimos imágenes y algunos documentos
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'doc', 'docx'];

        if (!in_array($ext, $permitidas)) {
            header('Location: expositor_nuevo.php?error=FormatoArchivoNoValido');
            exit;
        }

        // Nombre único
        $nombreUnico = uniqid('expo_', true) . '.' . $ext;

        // Carpeta dentro de /public
        $carpetaRel = 'uploads/expositores/';     
        $carpetaAbs = __DIR__ . '/' . $carpetaRel; // __DIR__ aquí es la carpeta /public

        $carpetaAbs = __DIR__ . '/' . $carpetaRel;
        if (!is_dir($carpetaAbs)) {
            mkdir($carpetaAbs, 0775, true);
        }

        $destinoAbs = $carpetaAbs . $nombreUnico;
        $destinoRel = $carpetaRel . $nombreUnico;  // esto va a la BD

        if (move_uploaded_file($tmpName, $destinoAbs)) {
        $rutaFoto = $destinoRel;                // <- guardar esto en foto_url
        } else {
            header('Location: expositor_nuevo.php?error=ErrorArchivo');
            exit;
        }

        // Ruta que se guarda en la BD
        $rutaFoto = $destinoRel;

    } else {
        header('Location: expositor_nuevo.php?error=ErrorArchivo');
        exit;
    }
}

// 3. Crear el objeto Expositor y guardar en BD
$expositor = new Expositor();
$expositor->setNombre($nombre);
$expositor->setCargo($cargo);
$expositor->setOrganizacion($organizacion);
$expositor->setEmail($email);
$expositor->setFotoUrl($rutaFoto);   // ahora es la ruta del archivo subido (o null)
$expositor->setBio($bio);
$expositor->setEstado($estado);

$controller = new ExpositorController();
$ok = $controller->create($expositor);

if ($ok) {
    header('Location: expositores_index.php?success=1');
    exit;
} else {
    echo 'Error al guardar el expositor.';
}