<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

include 'layout/header.php';
require_once __DIR__ . '/../app/Models/eventoModel.php';

// Instancia del modelo
$eventoModel = new Evento();

// BUSCADOR
$busqueda = $_GET['buscar'] ?? '';

if (!empty($busqueda)) {
    $eventos = $eventoModel->buscar($busqueda);
} else {
    $eventos = $eventoModel->obtenerProximos(1000);
}
?>

<main class="main">

<section class="section"
  style="
    padding-top: 130px;
    padding-bottom: 60px;
    min-height: 100vh;
    background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #fa9b0b);
  ">

  <div class="container-fluid">
    <div class="row g-4">

      <!-- SIDEBAR -->
      <aside class="col-lg-3 col-md-4">
        <div class="card border-0 shadow-lg rounded-4"
             style="background: rgba(25, 20, 20, 0.96); color: #fff;">
          <div class="card-body p-3">

            <?php
              $active = 'eventos';
              include 'layout/sidebar_admin.php';
            ?>

          </div>
        </div>
      </aside>

      <!-- CONTENIDO PRINCIPAL -->
      <div class="col-lg-9 col-md-8">

        <div class="card border-0 shadow-lg rounded-4"
             style="background: rgba(15, 10, 10, 0.96);">
          <div class="card-body p-4">

            <!-- TITULO -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
              <div>
                <h3 class="mb-1 text-white">Gestión de eventos</h3>
                <p class="mb-0" style="color: #fa9b0b;">
                  Administra los eventos creados en la plataforma.
                </p>
              </div>

              <span class="badge rounded-pill"
                    style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
                <i class="bi bi-calendar-event me-1"></i>Administrador
              </span>
            </div>

            <!-- ALERTAS -->
            <?php if (isset($_SESSION['success'])): ?>
              <div class="alert alert-success"><?= $_SESSION['success']; ?></div>
              <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
              <div class="alert alert-danger"><?= $_SESSION['error']; ?></div>
              <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- PANEL SUPERIOR -->
            <div class="mb-4 p-3 rounded-4"
                 style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

              <div class="row g-3 justify-content-between align-items-center">

                <!-- Botón nuevo evento -->
                <div class="col-auto d-flex gap-2">
                  <a href="crear_evento_view.php" 
                     class="btn fw-semibold"
                     style="
                       background-color:#fa9b0b;
                       border-color:#fa9b0b;
                       color:#fff !important;
                     ">
                    <i class="bi bi-plus-lg me-1" style="color:#fff !important;"></i>
                    Nuevo evento
                  </a>
                </div>

                <!-- BUSCADOR -->
                <div class="col-auto">
                  <form class="input-group input-group-sm" method="GET">
                    <input type="text"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="Buscar evento..."
                           name="buscar"
                           value="<?= htmlspecialchars($busqueda) ?>">

                    <button class="btn btn-outline-light"
                            type="submit"
                            style="border-color:#fa9b0b;">
                      <i class="bi bi-search" style="color:#ffffff;"></i>
                    </button>
                  </form>
                </div>

              </div>
            </div>

            <!-- TABLA -->
            <div class="p-3 rounded-4"
                 style="background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.05);">

              <form id="formEliminarSeleccionados" action="eventos_eliminar_seleccionados.php" method="POST">

                <div class="table-responsive">
                  <table class="table table-dark table-hover align-middle mb-0"
                         style="background: rgba(10,10,10,0.9);">

                    <thead style="background: rgba(255,255,255,0.03);">
                      <tr>
                        <th width="40"><input type="checkbox" class="form-check-input" id="checkAll"></th>
                        <th width="140">Acciones</th>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha inicio</th>
                        <th>Lugar</th>
                        <th>Descripción</th>

                        <!-- ⭐ NUEVA COLUMNA QR -->
                        <th>QR</th>

                      </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($eventos)): ?>
                      <?php foreach ($eventos as $ev): ?>

                      <tr>
                        <!-- CHECKBOX -->
                        <td>
                          <input type="checkbox" class="form-check-input" name="ids[]" value="<?= $ev['id'] ?>">
                        </td>

                        <!-- ACCIONES -->
                        <td>
                          <div class="btn-group btn-group-sm">
                            <a href="evento_ver.php?id=<?= $ev['id'] ?>" class="btn btn-outline-info">
                              <i class="bi bi-eye"></i>
                            </a>
                            <a href="evento_editar.php?id=<?= $ev['id'] ?>" class="btn btn-outline-warning">
                              <i class="bi bi-pencil"></i>
                            </a>
                            <a href="evento_eliminar.php?id=<?= $ev['id'] ?>" 
                               class="btn btn-outline-danger"
                               onclick="return confirm('¿Eliminar este evento?');">
                               <i class="bi bi-trash"></i>
                            </a>
                          </div>
                        </td>

                        <td><?= $ev['id'] ?></td>
                        <td><?= htmlspecialchars($ev['titulo']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($ev['fecha_hora_inicio'])) ?></td>
                        <td><?= htmlspecialchars($ev['lugar'] ?? '-') ?></td>
                        <td><?= htmlspecialchars(mb_substr(strip_tags($ev['descripcion']), 0, 60)) ?>...</td>

                        <!-- ⭐ COLUMNA QR (FUNCIONAL) -->
                        <td>
                          <a href="qr_evento.php?id=<?= $ev['id']; ?>" target="_blank">
                            <img src="qr_evento.php?id=<?= $ev['id']; ?>"
                                 alt="QR"
                                 style="width:60px; height:60px; border-radius:6px;">
                          </a>
                        </td>

                      </tr>

                      <?php endforeach; ?>
                    <?php else: ?>

                      <tr>
                        <td colspan="8" class="text-center">
                          No se encontraron eventos.
                        </td>
                      </tr>

                    <?php endif; ?>

                    </tbody>

                  </table>
                </div>

                <!-- ✅ BOTÓN ELIMINAR SELECCIONADOS (AGREGADO SIN CAMBIAR NADA MÁS) -->
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-secondary">
                  <button type="button" id="btnEliminarSeleccionados" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Eliminar seleccionados
                  </button>
                </div>

              </form>

            </div>

          </div>
        </div>

      </div><!-- col -->

    </div><!-- row -->
  </div><!-- container -->

</section>

</main>

<!-- ✅ SCRIPT (AGREGADO) -->
<script>
// Seleccionar / deseleccionar todos
document.getElementById('checkAll')?.addEventListener('change', e => {
  document.querySelectorAll('input[name="ids[]"]').forEach(chk => chk.checked = e.target.checked);
});

// Botón eliminar seleccionados
document.getElementById('btnEliminarSeleccionados')?.addEventListener('click', () => {
  const seleccionados = document.querySelectorAll('input[name="ids[]"]:checked');

  if (seleccionados.length === 0) {
    alert('Seleccione al menos un evento.');
    return;
  }

  if (confirm('¿Deseas desactivar los eventos seleccionados?')) {
    document.getElementById('formEliminarSeleccionados').submit();
  }
});
</script>

<?php include 'layout/footer.php'; ?>
