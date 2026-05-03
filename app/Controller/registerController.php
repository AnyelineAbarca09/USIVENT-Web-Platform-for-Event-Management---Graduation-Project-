<?php
require_once __DIR__ . "/../Models/usuarioModel.php";

class registerController {

    public function index() {
        include __DIR__ . "/../../public/register.php";
    }

    public function registrar() {
        session_start();

        $nombre = $_POST["nombre"] ?? "";
        $email = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";
        $password2 = $_POST["password2"] ?? "";
        $rol = $_POST["rol"] ?? "estudiante";

        // Validar campos vacíos
        if (empty($nombre) || empty($email) || empty($password)) {
            $_SESSION["error"] = "Todos los campos son obligatorios.";
            header("Location: /USIVENT_PROJECT/public/register.php");
            exit;
        }

        // Validar que las contraseñas coincidan
        if ($password !== $password2) {
            $_SESSION["error"] = "Las contraseñas no coinciden.";
            header("Location: /USIVENT_PROJECT/public/register.php");
            exit;
        }

        // Validar email duplicado
        if (Usuario::existeEmail($email)) {
            $_SESSION["error"] = "El correo ya está registrado.";
            header("Location: /USIVENT_PROJECT/public/register.php");
            exit;
        }

        // ===== PROCESAR FOTO DE PERFIL =====
        $foto_url = null;

        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                $nombreOriginal = $_FILES['foto_perfil']['name'];
                $tmpName        = $_FILES['foto_perfil']['tmp_name'];

                $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
                $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

                if (!in_array($ext, $permitidas)) {
                    $_SESSION["error"] = "Formato de imagen no permitido. Usa JPG, PNG o WEBP.";
                    header("Location: /USIVENT_PROJECT/public/register.php");
                    exit;
                }

                $nombreUnico = uniqid('user_', true) . '.' . $ext;
                $carpetaRel  = '/uploads/users/';
                $carpetaAbs  = dirname(__DIR__, 2) . '/public' . $carpetaRel;

                // Crear carpeta si no existe
                if (!is_dir($carpetaAbs)) {
                    if (!@mkdir($carpetaAbs, 0775, true)) {
                        $_SESSION["error"] = "Error al crear directorio para fotos. Contacta al administrador.";
                        header("Location: /USIVENT_PROJECT/public/register.php");
                        exit;
                    }
                }

                $destinoAbs = $carpetaAbs . $nombreUnico;
                $destinoRel = $carpetaRel . $nombreUnico;

                if (!move_uploaded_file($tmpName, $destinoAbs)) {
                    $_SESSION["error"] = "Error al guardar la foto de perfil.";
                    header("Location: /USIVENT_PROJECT/public/register.php");
                    exit;
                }

                $foto_url = $destinoRel;
            } else {
                $_SESSION["error"] = "Error en la carga del archivo de imagen.";
                header("Location: /USIVENT_PROJECT/public/register.php");
                exit;
            }
        }

        // Hashear contraseña
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        // Registrar usuario con foto
        $ok = Usuario::registrar($nombre, $email, $password_hash, $rol, $foto_url);

        if ($ok) {
            $_SESSION["success"] = "Registro exitoso. Ahora puedes iniciar sesión.";
            header("Location: /USIVENT_PROJECT/public/login.php");
            exit;
        } else {
            $_SESSION["error"] = "Error al registrar. Intenta de nuevo.";
            header("Location: /USVENT_PROJECT/public/register.php");
            exit;
        }
    }
}

// Manejar acciones directas
if (isset($_GET["action"])) {
    $c = new registerController();
    $action = $_GET["action"];

    if (method_exists($c, $action)) {
        $c->$action();
    }
}
