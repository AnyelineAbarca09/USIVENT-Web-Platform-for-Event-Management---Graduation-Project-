<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Página actual
$currentPage = basename($_SERVER['PHP_SELF']);

$noUserPages = ['login.php', 'register.php', 'register_action.php'];

function obtenerInicial($nombre) {
    return strtoupper(substr(trim($nombre), 0, 1));
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usivent</title>

  <link href="assets/img/logo_usivent_cuadrado@3x.png" rel="icon">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    .user-photo {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid white;
    }

    .user-initial {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #ffffff22;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 17px;
        font-weight: 700;
        border: 2px solid white;
    }

    .header-container {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 25px;
    }

    .header-left {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 40px;
    }

    .header-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 20px;
    }

    .btn-login {
        padding: 8px 18px;
        border: 2px solid #fa9b0b;
        color: #fa9b0b;
        border-radius: 4px;
        font-weight: 600;
        transition: .3s;
    }
    .btn-login:hover {
        background: #fa9b0b;
        color: white;
    }

    .btn-register {
        padding: 8px 18px;
        background: #fa9b0b;
        color: white;
        border-radius: 4px;
        font-weight: 600;
        transition: .3s;
    }
    .btn-register:hover {
        opacity: .85;
        color: white;
    }

    .user-dropdown-toggle {
        background: transparent;
        border: 0;
        color: #ffffff;
        padding: 4px 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        cursor: pointer;
    }
    .user-dropdown-toggle:hover {
        background: #ffffff11;
    }

    .user-dropdown-menu {
        min-width: 230px;
        padding: .5rem 0;
    }

    .user-dropdown-menu .dropdown-item i {
        margin-right: .45rem;
    }

    .user-name-small {
        font-size: 0.85rem;
        color: #888;
    }
  </style>

</head>

<body class="index-page">

<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="header-container">

    <!-- IZQUIERDA: LOGO + MENÚ -->
    <div class="header-left">

      <!-- LOGO -->
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo_horizontal.svg" alt="USIVENT" style="height: 70px;">
      </a>

      <!-- MENÚ PRINCIPAL USIVENT -->
      <nav id="navmenu" class="navmenu">
        <ul>

          <!-- Página principal -->
          <li><a href="index.php" class="active">Inicio</a></li>

          <!-- Catálogo principal de eventos -->
          <li><a href="principal_eventos.php">Eventos</a></li>

          <!-- Expositores -->
          <li><a href="expositores_index.php">Expositores</a></li>

          <!-- Calendario -->
          <li><a href="calendar.php">Calendario</a></li>

          <!-- Información general -->
          <li class="dropdown">
            <a href="#"><span>Información</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="sobre_usivent.php">¿Qué es USIVENT?</a></li>
              <li><a href="faq.php">Preguntas frecuentes</a></li>
              <li><a href="about.php">Sobre nosotros</a></li>
              <li><a href="contacto.php">Contacto</a></li>
              
            
            </ul>
          </li>

          <!-- ADMIN / ORGANIZADOR -->
          <?php if (isset($_SESSION['usuario']) &&
                    ($_SESSION['usuario']['rol'] === 'admin' ||
                     $_SESSION['usuario']['rol'] === 'organizador')): ?>

            <li class="dropdown">
              <a href="#"><span>Administración</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="panel_admin.php">Panel general</a></li>
                <li><a href="principal_eventos.php">Listado de eventos</a></li>
                <li><a href="crear_evento_view.php">Crear evento</a></li>
                <li><a href="categorias_views.php">Categorías</a></li>
                <li><a href="expositores_index.php">Expositores</a></li>
              </ul>
            </li>

          <?php endif; ?>

        </ul>

        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>

    <!-- DERECHA: LOGIN/REGISTRO O USUARIO -->
    <div class="header-right">

      <?php if (!isset($_SESSION['usuario']) || in_array($currentPage, $noUserPages)): ?>

        <!-- NO LOGUEADO -->
        <a class="btn-login" href="login.php">Login</a>
        <a class="btn-register" href="register.php">Registrarse</a>

      <?php else: ?>

        <?php
          $foto   = $_SESSION['usuario']['foto']  ?? null;
          $nombre = $_SESSION['usuario']['nombre'] ?? 'Usuario';
          $rol    = $_SESSION['usuario']['rol']    ?? null;
          $inicial = obtenerInicial($nombre);
        ?>

        <!-- DROPDOWN DE USUARIO -->
        <div class="dropdown">
          <button
              class="user-dropdown-toggle"
              type="button"
              id="userDropdown"
              data-bs-toggle="dropdown"
              aria-expanded="false">

            <?php if ($foto && file_exists("assets/img/users/" . $foto)): ?>
              <img src="assets/img/users/<?= htmlspecialchars($foto) ?>" class="user-photo">
            <?php else: ?>
              <div class="user-initial"><?= $inicial ?></div>
            <?php endif; ?>

            <span><?= htmlspecialchars($nombre) ?></span>
            <i class="bi bi-chevron-down"></i>
          </button>

          <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu" aria-labelledby="userDropdown">

            <li class="px-3 pb-1">
              <div class="fw-semibold"><?= htmlspecialchars($nombre) ?></div>
              <?php if ($rol): ?>
                <div class="user-name-small text-capitalize"><?= htmlspecialchars($rol) ?></div>
              <?php endif; ?>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item" href="perfil.php">
                <i class="bi bi-person"></i> Mi perfil
              </a>
            </li>

            <?php if ($rol === 'admin' || $rol === 'organizador'): ?>
              <li>
                <a class="dropdown-item" href="panel_admin.php">
                  <i class="bi bi-speedometer2"></i> Panel de administración
                </a>
              </li>
            <?php endif; ?>

            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item text-danger" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
              </a>
            </li>

          </ul>
        </div>

      <?php endif; ?>

    </div>

  </div>
</header>
