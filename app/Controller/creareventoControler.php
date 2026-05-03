<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../db/connection.php';

$pdo = (new Connection())->connect();

// ID del usuario creador (si más adelante usás login)
$creado_por = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : null;

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../public/crear_evento_view.php?error=MetodoNoPermitido');
    exit();
}

// ===== FUNCIONES DE LIMPIEZA =====
function limpiarPlano($valor) {
    // Campos SIN HTML (título, modalidad, lugar)
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

function limpiarTexto($valor) {
    // Campos donde NO queremos etiquetas HTML
    return trim(strip_tags($valor));
}

// ===== 1. RECOLECCIÓN DE DATOS =====
$titulo             = isset($_POST['titulo'])             ? limpiarPlano($_POST['titulo'])            : '';
$descripcion        = isset($_POST['descripcion'])        ? limpiarTexto($_POST['descripcion'])       : '';
$contenido_html     = $_POST['contenido_html'] ?? null;
$mensaje_bienvenida = isset($_POST['mensaje_bienvenida']) ? limpiarTexto($_POST['mensaje_bienvenida']) : null;
$modalidad          = isset($_POST['modalidad'])          ? limpiarPlano($_POST['modalidad'])         : '';

$fecha_hora_inicio  = isset($_POST['fecha_hora_inicio'])  ? trim($_POST['fecha_hora_inicio'])         : '';
$fecha_hora_final   = !empty($_POST['fecha_hora_final'])  ? trim($_POST['fecha_hora_final'])          : null;
$lugar              = !empty($_POST['lugar'])             ? limpiarPlano($_POST['lugar'])             : null;

// ✅ CORREGIDO: checkbox "estado"
// Si viene en POST → evento ACTIVO (1)
// Si NO viene → evento INACTIVO (0)
$estado = isset($_POST['estado']) ? 1 : 0;

// Categorías: soportar tanto `categorias[]` como `categoria_id`
if (isset($_POST['categorias']) && is_array($_POST['categorias'])) {
    $categorias = $_POST['categorias'];
} elseif (isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '') {
    $categorias = [ (int) $_POST['categoria_id'] ];
} else {
    $categorias = [];
}

// ===== 2. VALIDACIÓN MÍNIMA =====

$errores = [];

if ($titulo === '')            $errores[] = 'titulo';
if ($descripcion === '')       $errores[] = 'descripcion';
if ($modalidad === '')         $errores[] = 'modalidad';
if ($fecha_hora_inicio === '') $errores[] = 'fecha_hora_inicio';

if (!empty($errores)) {
    $lista = urlencode(implode(',', $errores));
    header("Location: ../../public/crear_evento_view.php?error=CamposObligatorios&campos={$lista}");
    exit();
}

// ===== 3. AJUSTAR FORMATO DE FECHAS =====

if (!empty($fecha_hora_inicio)) {
    $fecha_hora_inicio = str_replace('T', ' ', $fecha_hora_inicio);
    if (strlen($fecha_hora_inicio) === 16) { 
        $fecha_hora_inicio .= ':00';
    }
}

if (!empty($fecha_hora_final)) {
    $fecha_hora_final = str_replace('T', ' ', $fecha_hora_final);
    if (strlen($fecha_hora_final) === 16) {
        $fecha_hora_final .= ':00';
    }
}

// ===== 4. IMAGEN DE PORTADA =====

$ruta_imagen = null;

if (isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['imagen_portada']['error'] === UPLOAD_ERR_OK) {

        $nombreOriginal = $_FILES['imagen_portada']['name'];
        $tmpName        = $_FILES['imagen_portada']['tmp_name'];

        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $permitidas)) {
            header("Location: ../../public/crear_evento_view.php?error=FormatoImagenNoValido");
            exit();
        }

        $nombreUnico = uniqid('evento_', true) . '.' . $ext;
        $carpetaRel  = '/uploads/eventos/';

        $carpetaAbs  = dirname(__DIR__, 2) . '/public' . $carpetaRel;

        if (!is_dir($carpetaAbs)) {
            if (!@mkdir($carpetaAbs, 0775, true)) {
                error_log('No se pudo crear directorio: ' . $carpetaAbs);
                header("Location: ../../public/crear_evento_view.php?error=ErrorCarpetaUploads");
                exit();
            }
        }

        $destinoAbs = $carpetaAbs . $nombreUnico;
        $destinoRel = $carpetaRel . $nombreUnico;

        if (!move_uploaded_file($tmpName, $destinoAbs)) {
            error_log('Error al mover archivo: ' . $tmpName . ' a ' . $destinoAbs);
            header("Location: ../../public/crear_evento_view.php?error=ErrorSubiendoImagen");
            exit();
        }

        $ruta_imagen = $destinoRel;

    } else {
        header("Location: ../../public/crear_evento_view.php?error=ErrorImagen");
        exit();
    }
}

// ===== 5. INSERTAR EVENTO + IMAGEN + CATEGORÍAS + EXPOSITORES =====

try {
    $pdo->beginTransaction();

    // Insertar en eventos
    $sql = "INSERT INTO eventos 
            (creado_por, titulo, descripcion, contenido_html, modalidad,
             fecha_hora_inicio, fecha_hora_final, lugar, mensaje_bienvenida, estado)
            VALUES
            (:creado_por, :titulo, :descripcion, :contenido_html, :modalidad,
             :fecha_hora_inicio, :fecha_hora_final, :lugar, :mensaje_bienvenida, :estado)";

    $query = $pdo->prepare($sql);

    $query->bindParam(':creado_por',         $creado_por, \PDO::PARAM_INT);
    $query->bindParam(':titulo',             $titulo);
    $query->bindParam(':descripcion',        $descripcion);
    $query->bindParam(':contenido_html',     $contenido_html);
    $query->bindParam(':modalidad',          $modalidad);
    $query->bindParam(':fecha_hora_inicio',  $fecha_hora_inicio);
    $query->bindParam(':fecha_hora_final',   $fecha_hora_final);
    $query->bindParam(':lugar',              $lugar);
    $query->bindParam(':mensaje_bienvenida', $mensaje_bienvenida);
    $query->bindParam(':estado',             $estado, \PDO::PARAM_INT);

    if (!$query->execute()) {
        throw new \Exception('Error ejecutando INSERT en eventos');
    }

    $id_evento = $pdo->lastInsertId();

    if (empty($id_evento)) {
        throw new \Exception('No se generó ID para el evento');
    }

    // Insertar imagen de portada
    if (!empty($ruta_imagen)) {
        $sqlImg = "INSERT INTO imagenes (evento_id, nombre, descripcion, url_imagen, enum_tipo)
                   VALUES (:evento_id, :nombre, :descripcion, :url_imagen, 'portada')";
        $qImg = $pdo->prepare($sqlImg);

        $nombreImg = 'Portada ' . $titulo;
        $descImg   = null;

        $qImg->bindParam(':evento_id',  $id_evento, \PDO::PARAM_INT);
        $qImg->bindParam(':nombre',     $nombreImg);
        $qImg->bindParam(':descripcion',$descImg);
        $qImg->bindParam(':url_imagen', $ruta_imagen);

        if (!$qImg->execute()) {
            throw new \Exception('Error insertando imagen en tabla imagenes');
        }
    }

    // ===== CATEGORÍAS =====
    $categorias = array_filter(array_map('intval', $categorias));

    if (!empty($categorias)) {
        $sqlCat = "INSERT INTO eventos_categorias (evento_id, categoria_id) 
                   VALUES (:evento, :categoria)";
        $qCat = $pdo->prepare($sqlCat);

        foreach ($categorias as $cat) {
            $qCat->bindValue(':evento',    $id_evento, \PDO::PARAM_INT);
            $qCat->bindValue(':categoria', $cat,       \PDO::PARAM_INT);

            if (!$qCat->execute()) {
                throw new \Exception('Error insertando categoría ' . $cat);
            }
        }
    }

    // ===== EXPOSITORES =====
    $expositores = [];

    if (isset($_POST['expositores']) && is_array($_POST['expositores'])) {
        $expositores = array_filter(array_map('intval', $_POST['expositores']));
    }

    if (!empty($expositores)) {
        $sqlExp = "INSERT INTO eventos_expositores (evento_id, expositor_id)
                   VALUES (:evento, :expositor)";
        $qExp = $pdo->prepare($sqlExp);

        foreach ($expositores as $expId) {
            $qExp->bindValue(':evento',    $id_evento, \PDO::PARAM_INT);
            $qExp->bindValue(':expositor', $expId,     \PDO::PARAM_INT);

            if (!$qExp->execute()) {
                throw new \Exception('Error insertando expositor ' . $expId);
            }
        }
    }

    $pdo->commit();

} catch (\PDOException $e) {
    $pdo->rollBack();
    error_log('Error BD al crear evento: ' . $e->getMessage());
    $_SESSION['error'] = 'Error en base de datos: ' . $e->getMessage();
    header('Location: ../../public/crear_evento_view.php');
    exit();

} catch (\Exception $e) {
    $pdo->rollBack();
    error_log('Error general al crear evento: ' . $e->getMessage());
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
    header('Location: ../../public/crear_evento_view.php');
    exit();
}

// ===== 6. REDIRIGIR =====

// ✅ AHORA vuelve directo al listado de eventos (principal_eventos.php)
$_SESSION['success'] = "Evento '{$titulo}' creado exitosamente con ID #{$id_evento}";
header("Location: ../../public/principal_eventos.php");
exit();
