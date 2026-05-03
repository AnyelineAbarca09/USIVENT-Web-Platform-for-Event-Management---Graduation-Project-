<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


// Conexión y consulta de últimos eventos
require_once __DIR__ . '/../app/db/connection.php';
$pdo = (new Connection())->connect();

$stmt = $pdo->query("SELECT id, titulo, modalidad, fecha_hora_inicio FROM eventos ORDER BY id DESC LIMIT 5");
$eventos = $stmt->fetchAll(\PDO::FETCH_ASSOC);

include 'layout/header.php';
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
          <div class="card h-100 border-0 shadow-lg rounded-4"
               style="background: rgba(25, 20, 20, 0.96); color: #fff;">
            <div class="card-body p-3">

              <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 text-uppercase small">Panel administrador</h6>
                <span class="badge bg-warning text-dark">USIVENT</span>
              </div>

              <hr class="border-secondary opacity-50">

              <?php
                // Para resaltar el item en el sidebar
                $active = 'crear_evento_view'; // o pon otro identificador si tienes uno para "status"
                include 'layout/sidebar_admin.php';
              ?>

            </div>
          </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL: STATUS CREAR EVENTO -->
        <div class="col-lg-9 col-md-8">

          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96); color:#fff;">
            <div class="card-body p-4">

              <!-- ENCABEZADO -->
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="mb-1 text-white">Estado de creación de evento</h3>
                  <p class="mb-0" style="color: #fa9b0b;">
                    Aquí puedes ver el resultado del registro y un resumen de los últimos eventos creados.
                  </p>
                </div>

                <a href="crear_evento_view.php"
                   class="btn btn-outline-light btn-sm">
                  ← Volver a crear evento
                </a>
              </div>

              <!-- MENSAJES DE ESTADO -->
              <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger border-0 rounded-3"
                     style="background: rgba(220, 53, 69, 0.12); color:#ff6b6b;">
                  <h5 class="mb-1">
                    <i class="bi bi-x-circle me-2"></i>Error al crear evento
                  </h5>
                  <p class="mb-0">
                    <?= $_SESSION['error']; ?>
                  </p>
                </div>
                <?php unset($_SESSION['error']); ?>

              <?php elseif (isset($_SESSION['success'])): ?>
                <div class="alert border-0 rounded-3"
                     style="
                            background: rgba(40, 167, 69, 0.10);
                            border: 1px solid rgba(40, 167, 69, 0.35);
                            color: #51ff8a;
                            padding: 18px;
                        ">

                    <h5 class="mb-1" style="color:#51ff8a;">
                        <i class="bi bi-check-circle me-2" style="color:#51ff8a;"></i>
                        Evento creado exitosamente
                    </h5>

                    <p class="mb-0" style="color:#c8ffdd;">
                        <?= $_SESSION['success']; ?>
                    </p>

                </div>
                <?php unset($_SESSION['success']); ?>

              <?php else: ?>
                <div class="alert border-0 rounded-3"
                     style="background: rgba(255,255,255,0.03); color:#f1f1f1;">
                  <p class="mb-0">
                    No hay mensajes recientes de creación de eventos.
                  </p>
                </div>
              <?php endif; ?>

              <!-- SEPARADOR -->
              <hr class="border-secondary opacity-50 my-4">

              <!-- ÚLTIMOS EVENTOS CREADOS -->
              <?php if (!empty($eventos)): ?>
                <div class="mb-3 d-flex justify-content-between align-items-center">
                  <h5 class="mb-0 text-white">Últimos eventos creados</h5>
                  <small class="text-muted">
                    Mostrando los 5 más recientes
                  </small>
                </div>

                <div class="table-responsive">
                  <table class="table table-dark table-borderless align-middle mb-0"
                         style="background: rgba(255,255,255,0.02);">
                    <thead>
                      <tr style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                        <th class="py-3">ID</th>
                        <th class="py-3">Título</th>
                        <th class="py-3">Modalidad</th>
                        <th class="py-3">Fecha inicio</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($eventos as $evt): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                          <td class="py-2">
                            <span class="badge bg-secondary">
                              <?= $evt['id']; ?>
                            </span>
                          </td>
                          <td class="py-2">
                            <?= htmlspecialchars($evt['titulo']); ?>
                          </td>
                          <td class="py-2 text-capitalize">
                            <?= htmlspecialchars($evt['modalidad']); ?>
                          </td>
                          <td class="py-2">
                            <small class="text-muted">
                              <?= $evt['fecha_hora_inicio']; ?>
                            </small>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <p class="text-muted mb-0">
                  No hay eventos registrados aún.
                </p>
              <?php endif; ?>

            </div>
          </div>

        </div><!-- col contenido -->

      </div><!-- row -->
    </div><!-- container-fluid -->

  </section>

</main>

<?php include 'layout/footer.php'; ?>
