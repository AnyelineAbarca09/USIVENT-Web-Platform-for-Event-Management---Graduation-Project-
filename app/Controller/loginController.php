<?php
// app/Controller/loginController.php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../Models/usuarioModel.php';

// Asegurar que venga por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /usivent_project/public/login.php');
    exit;
}

// Obtener datos del formulario
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

// Validaciones básicas
if ($email === '' || $pass === '') {
    header('Location: /usivent_project/public/login.php?error=Complete_todos_los_campos');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /usivent_project/public/login.php?error=Email_no_valido');
    exit;
}

// Buscar usuario en BD
$usuarioModel = new Usuario();
/** @var array|null $usuario */
$usuario = $usuarioModel->obtenerPorEmail($email);

if (!$usuario) {
    header('Location: /usivent_project/public/login.php?error=Usuario_no_encontrado');
    exit;
}

// Verificar contraseña
if (!password_verify($pass, $usuario['password_hash'])) {
    header('Location: /usivent_project/public/login.php?error=Contrasena_incorrecta');
    exit;
}

// AQUI: estado numérico 1 = activo, 0 = inactivo
$estadoBD = isset($usuario['estado']) ? (int) $usuario['estado'] : 0;
if ($estadoBD !== 1) {
    header('Location: /usivent_project/public/login.php?error=Usuario_inactivo');
    exit;
}

// Login OK → crear sesión
session_regenerate_id(true);

$_SESSION['usuario'] = [
    'id'        => (int) $usuario['id'],
    'nombre'    => $usuario['nombre'],
    'email'     => $usuario['email'],
    'rol'       => $usuario['rol'],
    'estado'    => $estadoBD,                       // NUMÉRICO
    'idUsuario' => $usuario['idUsuario'] ?? null,
];

// Datos para las validaciones de seguridad del middleware
$_SESSION['ultimo_movimiento'] = time();
$_SESSION['user_agent']        = $_SERVER['HTTP_USER_AGENT'] ?? '';
$_SESSION['ip']                = $_SERVER['REMOTE_ADDR'] ?? '';
unset($_SESSION['regenerado']); // para que el middleware regenere si lo desea

// Redirección según rol
switch ($usuario['rol']) {
    case 'admin':
        header('Location: /usivent_project/public/panel_admin.php');
        break;

    case 'organizador':
        header('Location: /usivent_project/public/panel_organizador.php');
        break;

    default: // estudiante u otros
        header('Location: /usivent_project/public/principal_eventos.php');
        break;
}

exit;
