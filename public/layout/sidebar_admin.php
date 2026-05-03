<?php
// public/layout/sidebar_admin.php

$usuarioNombre = $_SESSION['usuario']['nombre'] ?? 'Usuario';
$usuarioRol    = $_SESSION['usuario']['rol']    ?? 'admin';
?>

<style>
  .admin-badge {
    font-size: 0.75rem;
    padding: 0.1rem 0.45rem;
  }

  .admin-sidebar .text-uppercase {
    color: #d4d4d4;
    letter-spacing: .5px;
    font-weight: 600;
    margin-top: 0.9rem;
    margin-bottom: 0.3rem;
    display: block;
  }

  .admin-sidebar .nav-link {
    font-size: 0.95rem;
    border-radius: 0.5rem;
    padding: 0.47rem 0.8rem;
    color: #eaeaea;
    display: flex;
    align-items: center;
    transition: 0.2s ease-in-out;
  }

  .admin-sidebar .nav-link i {
    font-size: 1.1rem;
    color: #e6e6e6;
  }

  .admin-sidebar .nav-link + .nav-link {
    margin-top: 0.15rem;
  }

  .admin-sidebar .nav-link.active {
    background-color: #fa9b0b;
    color: #fff;
  }

  .admin-sidebar .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.12);
    color: #fff;
  }

  .admin-sidebar .nav-link:focus,
  .admin-sidebar .nav-link:focus-visible {
    outline: none;
    box-shadow: none;
  }

  hr.admin-divider {
    border-color: rgba(255, 255, 255, 0.20);
    opacity: 1;
    margin: 0.7rem 0;
  }
  .badge.bg-warning {
  background-color: #fa9b0b !important;
  color: #000 !important;
  }

  .admin-sidebar-container .text-muted,
  .admin-sidebar-container .text-secondary {
  color: rgba(255, 255, 255, 0.70) !important;
  }

  .role-label {
  color: rgba(255, 255, 255, 0.75) !important;
  }

  .admin-sidebar-container .text-muted {
  color: rgba(255, 255, 255, 0.70) !important;
  }
  .panel-title-admin {
  color: #fa9b0b !important;
  font-weight: 600;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  }

  
</style>

<!-- CABECERA DEL SIDEBAR (DENTRO DE LA TARJETA DE LA VISTA) -->
<div class="d-flex align-items-center justify-content-between mb-2">
  <div>
    <h6 class="mb-0 panel-title-admin">Panel administrador</h6>
    <small class="text-muted role-label">Rol: <?= htmlspecialchars($usuarioRol) ?></small>
  </div>
  <span class="badge text-dark admin-badge" style="background-color:#fa9b0b;">USIVENT</span>
</div>

<hr class="admin-divider">

<!-- MENÚ -->
<nav class="nav flex-column admin-sidebar mt-2">

  <span class="text-uppercase small">General</span>

  <a href="panel_admin.php"
     class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">
    <i class="bi bi-speedometer2 me-2"></i>
    <span>Dashboard</span>
  </a>

  <hr class="admin-divider">

  <span class="text-uppercase small">Gestión</span>

  <a href="principal_eventos.php"
     class="nav-link <?= ($active ?? '') === 'eventos' ? 'active' : '' ?>">
    <i class="bi bi-calendar-event me-2"></i>
    <span>Eventos</span>
  </a>

  <a href="categorias_views.php"
     class="nav-link <?= ($active ?? '') === 'categorias' ? 'active' : '' ?>">
    <i class="bi bi-tags me-2"></i>
    <span>Categorías</span>
  </a>

  <a href="inscripciones_index.php"
     class="nav-link <?= ($active ?? '') === 'inscripciones' ? 'active' : '' ?>">
    <i class="bi bi-journal-check me-2"></i>
    <span>Inscripciones</span>
  </a>

  <a href="expositores_index.php"
    class="nav-link <?= ($active ?? '') === 'expositores' ? 'active' : '' ?>">
    <i class="bi bi-mic me-2"></i>
    <span>Expositores</span>
  </a>

  <hr class="admin-divider">

  <span class="text-uppercase small">Sistema</span>

  <a href="configuracion.php"
     class="nav-link <?= ($active ?? '') === 'config' ? 'active' : '' ?>">
    <i class="bi bi-gear me-2"></i>
    <span>Configuración</span>
  </a>

  <a href="logout.php" class="nav-link text-danger mt-2">
    <i class="bi bi-box-arrow-right me-2"></i>
    <span>Cerrar sesión</span>
  </a>

</nav>
