<?php
include('../app/config/config.php');
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


// SOLO ACEPTAMOS POST, SI NO, REDIRIGIMOS A CREAR EVENTO
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /organizador/eventos/crear?error=MetodoNoPermitido');
    exit();
}

// SANITIZAR FUNCIÓN BÁSICA,ELIMINA ESPACIOS Y CARACTERES ESPECIALES
function limpiar($valor) {
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

// RECOLECCION DE VARIABLES DEL FORMULARIO
//Los que dicen "limpiar" son los obligatorios y los que no, son opcionales
$titulo            = isset($_POST['titulo'])            ? limpiar($_POST['titulo'])            : '';
$descripcion       = isset($_POST['descripcion'])       ? limpiar($_POST['descripcion'])       : '';
$contenido_html    = isset($_POST['contenido_html'])    ? $_POST['contenido_html']            : null; // Puede llegar a tener HTML
$mensaje_bienvenida= isset($_POST['mensaje_bienvenida'])? $_POST['mensaje_bienvenida']        : null;
$modalidad         = isset($_POST['modalidad'])         ? limpiar($_POST['modalidad'])         : '';
$fecha_hora_inicio = isset($_POST['fecha_hora_inicio']) ? limpiar($_POST['fecha_hora_inicio']) : '';
$fecha_hora_final  = !empty($_POST['fecha_hora_final']) ? limpiar($_POST['fecha_hora_final'])  : null;
$lugar             = !empty($_POST['lugar'])            ? limpiar($_POST['lugar'])             : null;
$estado            = isset($_POST['estado'])            ? limpiar($_POST['estado'])            : 'borrador';

// Las categorías son un array
$categorias = isset($_POST['categorias']) && is_array($_POST['categorias'])
    ? $_POST['categorias']
    : [];

// Sin esta validacion minima, se devuelve a la de pagina con un error
$errores = [];

if ($titulo === '') {
    $errores[] = 'titulo';
}
if ($descripcion === '') {
    $errores[] = 'descripcion';
}
if ($modalidad === '') {
    $errores[] = 'modalidad';
}
if ($fecha_hora_inicio === '') {
    $errores[] = 'fecha_hora_inicio';
}

if (!empty($errores)) {
    $lista = urlencode(implode(',', $errores));
    header("Location: /organizador/eventos/crear?error=CamposObligatorios&campos={$lista}");
    exit();
}

// SE VERIFICA SI SE SUBIO UNA IMAGEN DE PORTADA
$ruta_imagen = null;

if (isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['imagen_portada']['error'] === UPLOAD_ERR_OK) {

        $nombreOriginal = $_FILES['imagen_portada']['name'];
        $tmpName        = $_FILES['imagen_portada']['tmp_name'];

        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $permitidas)) {
            header("Location: /organizador/eventos/crear?error=FormatoImagenNoValido");
            exit();
        }

        // Ruta donde se va a guardar la imagen 
        $nombreUnico = uniqid('evento_', true) . '.' . $ext;
        $carpetaRel  = '/uploads/eventos/';
        $carpetaAbs  = dirname(__DIR__) . $carpetaRel;

        if (!is_dir($carpetaAbs)) {
            mkdir($carpetaAbs, 0775, true);
        }

        $destinoAbs = $carpetaAbs . $nombreUnico;
        $destinoRel = $carpetaRel . $nombreUnico; // Esto es lo que se guarda en la BD

        if (!move_uploaded_file($tmpName, $destinoAbs)) {
            header("Location: /organizador/eventos/crear?error=ErrorSubiendoImagen");
            exit();
        }

        $ruta_imagen = $destinoRel;

    } else {
        header("Location: /organizador/eventos/crear?error=ErrorImagen");
        exit();
    }
}

// INSERTAR EN BD
try {

    $sql = "INSERT INTO eventos 
            (titulo, descripcion, contenido_html, mensaje_bienvenida, modalidad,
             fecha_hora_inicio, fecha_hora_final, lugar, estado, imagen_portada)
            VALUES
            (:titulo, :descripcion, :contenido_html, :mensaje_bienvenida, :modalidad,
             :fecha_hora_inicio, :fecha_hora_final, :lugar, :estado, :imagen_portada)";

    $query = $pdo->prepare($sql);

    $query->bindParam(':titulo',             $titulo);
    $query->bindParam(':descripcion',        $descripcion);
    $query->bindParam(':contenido_html',     $contenido_html);
    $query->bindParam(':mensaje_bienvenida', $mensaje_bienvenida);
    $query->bindParam(':modalidad',          $modalidad);
    $query->bindParam(':fecha_hora_inicio',  $fecha_hora_inicio);
    $query->bindParam(':fecha_hora_final',   $fecha_hora_final);
    $query->bindParam(':lugar',              $lugar);
    $query->bindParam(':estado',             $estado);
    $query->bindParam(':imagen_portada',     $ruta_imagen);

    $query->execute();

    // ID del evento que se acaba de crear
    $id_evento = $pdo->lastInsertId();

} catch (PDOException $e) {
    error_log('Error al crear evento: ' . $e->getMessage());
    header("Location: /organizador/eventos/crear?error=ErrorBD");
    exit();
}

// GUARDAR CATEGORIAS
$categorias = array_filter(array_map('intval', $categorias));

if (!empty($categorias) && !empty($id_evento)) {
    foreach ($categorias as $cat) {
        $sqlCat = "INSERT INTO eventos_categorias (evento_id, categoria_id) 
                   VALUES (:evento, :categoria)";
        $qCat = $pdo->prepare($sqlCat);
        $qCat->bindParam(':evento',    $id_evento, PDO::PARAM_INT);
        $qCat->bindParam(':categoria', $cat,       PDO::PARAM_INT);
        $qCat->execute();
    }
}

// REDIRIGIR CON UN MENSAJE 
header("Location: /organizador/eventos?exito=1");
exit();