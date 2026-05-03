<?php
// ------------------ INICIO SESIÓN ------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------ CONFIGURACIONES ------------------
$modoDesarrollador = true;     // TRUE = fuerza usuario de prueba
$tiempoInactividad = 1800;     // 30 minutos
$permitirCambioIP   = false;   // false = IP fija por sesión

// Este valor lo puede definir la página antes de incluir el middleware
// Ej: $rolesPermitidos = ['admin'];
$rolesPermitidos = $rolesPermitidos ?? null;

// ---------- MODO DESARROLLADOR ----------
if ($modoDesarrollador === true) {

    if (!isset($_SESSION['usuario'])) {
        $_SESSION['usuario'] = [
            'id'     => 1,
            'nombre' => 'Desarrollador',
            'email'  => 'dev@local.test',
            'rol'    => 'admin',
            // no uses 'estado' aquí, lo validaremos con BD si hace falta
        ];

        $_SESSION['ultimo_movimiento'] = time();
        $_SESSION['user_agent']        = $_SERVER['HTTP_USER_AGENT'] ?? 'cli';
        $_SESSION['ip']                = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    // En modo dev, si quieres, puedes SALTARTE el resto de validaciones:
    return;
}

// ------------------ VALIDAR SESIÓN ------------------
if (!isset($_SESSION['usuario'])) {
    header("Location: /usivent_project/public/login.php?error=No_autorizado");
    exit;
}

// ---------- VALIDAR ROL (ACL) ----------
if (is_array($rolesPermitidos)) {
    $rolActual = $_SESSION['usuario']['rol'] ?? null;

    if ($rolActual === null || !in_array($rolActual, $rolesPermitidos, true)) {
        header('Location: /usivent_project/public/index.php?error=No_autorizado');
        exit;
    }
}

// ---------- VALIDAR INACTIVIDAD ----------
if (isset($_SESSION['ultimo_movimiento'])) {
    if ((time() - $_SESSION['ultimo_movimiento']) > $tiempoInactividad) {
        session_unset();
        session_destroy();
        header("Location: /usivent_project/public/login.php?error=Sesion_expirada");
        exit;
    }
}

$_SESSION['ultimo_movimiento'] = time(); // refrescamos tiempo

// ------------------ VALIDAR USER AGENT ------------------
$userAgentActual = $_SERVER['HTTP_USER_AGENT'] ?? 'cli';

if (!isset($_SESSION['user_agent'])) {
    $_SESSION['user_agent'] = $userAgentActual;
}

if ($_SESSION['user_agent'] !== $userAgentActual) {
    session_destroy();
    header("Location: /usivent_project/public/login.php?error=Sesion_invalida");
    exit;
}

// ------------------ VALIDAR IP ------------------
$ipActual = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($permitirCambioIP === false) {
    if (!isset($_SESSION['ip'])) {
        $_SESSION['ip'] = $ipActual;
    }

    if ($_SESSION['ip'] !== $ipActual) {
        session_destroy();
        header("Location: /usivent_project/public/login.php?error=IP_invalida");
        exit;
    }
}

// ------------------ VALIDAR QUE EL USUARIO EXISTE EN BD ------------------
require_once __DIR__ . '/../Models/usuarioModel.php';
$usuarioModel = new Usuario();
$usuarioBD    = $usuarioModel->obtenerPorId($_SESSION['usuario']['id']);

if (!$usuarioBD) {
    session_unset();
    session_destroy();
    header("Location: /usivent_project/public/login.php?error=Usuario_no_existe");
    exit;
}

// ------------------ VALIDAR ESTADO DE USUARIO (USANDO BD) ------------------
if (isset($usuarioBD['estado']) && (int)$usuarioBD['estado'] !== 1) {
    session_destroy();
    header("Location: /usivent_project/public/login.php?error=Usuario_inactivo");
    exit;
}

// ------------------ REGENERAR ID DE SESIÓN (SEGURIDAD) ------------------
if (!isset($_SESSION['regenerado'])) {
    session_regenerate_id(true);
    $_SESSION['regenerado'] = true;
}
