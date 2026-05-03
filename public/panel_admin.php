<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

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
                // para resaltar el item del menú
                $active = 'dashboard';
                include 'layout/sidebar_admin.php';
              ?>

            </div>
          </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="col-lg-9 col-md-8">

          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96); color:#fff;">
            <div class="card-body p-4">

              <!-- Encabezado -->
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="mb-1 text-white">Dashboard administrador</h3>
                  <p class="mb-0" style="color: #fa9b0b;">
                    Resumen del sistema de eventos y actividad reciente.
                  </p>
                </div>

                <span class="badge rounded-pill"
                      style="background: rgba(56, 128, 255, 0.12); border: 1px solid #3b82f6; color:#bfdbfe;">
                  <i class="bi bi-person-gear me-1"></i> Rol: admin
                </span>
              </div>

              <!-- BLOQUE MÉTRICAS -->
              <div class="mb-4 p-3 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <div class="row g-3">
                  <div class="col-sm-6 col-xl-3">
                    <div class="h-100 p-3 rounded-4"
                         style="background: rgba(10,10,10,0.9); border: 1px solid rgba(255,255,255,0.04);">
                      <div class="d-flex align-items-center justify-content-between">
                        <div>
                          <p class="small mb-1" style="color:#ffffff;">Eventos activos</p>
                          <h4 class="mb-0 text-white">12</h4>
                        </div>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width: 38px; height: 38px; background-color: rgba(250,155,11,0.12);">
                          <i class="bi bi-calendar-event" style="color:#fa9b0b;"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-3">
                    <div class="h-100 p-3 rounded-4"
                         style="background: rgba(10,10,10,0.9); border: 1px solid rgba(255,255,255,0.04);">
                      <div class="d-flex align-items-center justify-content-between">
                        <div>
                           <p class="small mb-1" style="color:#ffffff;">Inscripciones hoy</p>
                          <h4 class="mb-0 text-white">48</h4>
                        </div>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width: 38px; height: 38px; background-color: rgba(25,135,84,0.15);">
                          <i class="bi bi-journal-check text-success"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-3">
                    <div class="h-100 p-3 rounded-4"
                         style="background: rgba(10,10,10,0.9); border: 1px solid rgba(255,255,255,0.04);">
                      <div class="d-flex align-items-center justify-content-between">
                        <div>
                           <p class="small mb-1" style="color:#ffffff;">Usuarios registrados</p>
                          <h4 class="mb-0 text-white">230</h4>
                        </div>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width: 38px; height: 38px; background-color: rgba(13,110,253,0.15);">
                          <i class="bi bi-people text-primary"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-3">
                    <div class="h-100 p-3 rounded-4"
                         style="background: rgba(10,10,10,0.9); border: 1px solid rgba(255,255,255,0.04);">
                      <div class="d-flex align-items-center justify-content-between">
                        <div>
                           <p class="small mb-1" style="color:#ffffff;">Categorías</p>
                          <h4 class="mb-0 text-white">8</h4>
                        </div>
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width: 38px; height: 38px; background-color: rgba(111,66,193,0.18);">
                          <i class="bi bi-tags" style="color:#e0b3ff;"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- BLOQUE ACCESOS RÁPIDOS -->
              <div class="mb-4 p-3 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <h4 class="mb-2 text-white">Accesos rápidos</h4>
                <p class="small mb-1" style="color:#ffffff;">
                  Atajos para las acciones más frecuentes dentro del panel de administración.
                </p>

                <!-- fila en línea -->
                <div class="d-flex flex-column flex-md-row gap-3">

                  <!-- Nuevo evento -->
                  <div class="flex-fill">
                    <a href="crear_evento_view.php"
                       class="btn w-100 d-flex align-items-center justify-content-between fw-semibold"
                       style="
                         background-color:#fa9b0b;
                         border-color:#fa9b0b;
                         color:#fff !important;
                       ">
                      <span style="color:#fff !important;">
                        <i class="bi bi-plus-circle me-2" style="color:#fff !important;"></i>
                        Nuevo evento
                      </span>
                      <i class="bi bi-arrow-right-short" style="color:#fff !important;"></i>
                    </a>
                  </div>

                  <!-- Gestionar usuarios -->
                  <div class="flex-fill">
                    <a href="#"
                       class="btn btn-outline-light w-100 d-flex align-items-center justify-content-between"
                       style="border-color: rgba(255,255,255,0.25);">
                      <span class="text-white">
                        <i class="bi bi-people me-2"></i>
                        Gestionar usuarios
                      </span>
                      <i class="bi bi-arrow-right-short text-white"></i>
                    </a>
                  </div>

                  <!-- Categorías de eventos -->
                  <div class="flex-fill">
                    <a href="#"
                       class="btn w-100 d-flex align-items-center justify-content-between"
                       style="background: rgba(250,155,11,0.08); border: 1px solid #fa9b0b; color:#ffc107;">
                      <span>
                        <i class="bi bi-tags me-2"></i>
                        Categorías de eventos
                      </span>
                      <i class="bi bi-arrow-right-short"></i>
                    </a>
                  </div>

                </div>
              </div>

              <!-- ACTIVIDAD RECIENTE -->
              <div class="p-3 rounded-4"
                   style="background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.05);">

                <h4 class="mb-3 text-white">Actividad reciente</h4>

                <div class="table-responsive">
                  <table class="table table-dark table-hover align-middle mb-0"
                         style="background: rgba(10,10,10,0.9);">
                    <thead style="background: rgba(255,255,255,0.03);">
                      <tr>
                        <th>Fecha</th>
                        <th>Acción</th>
                        <th>Módulo</th>
                        <th>Usuario</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>22/11/2025 14:35</td>
                        <td>Creó el evento "Semana de Ingeniería"</td>
                        <td>Eventos</td>
                        <td>admin@usivent</td>
                      </tr>
                      <tr>
                        <td>22/11/2025 13:10</td>
                        <td>Se registró un nuevo usuario</td>
                        <td>Usuarios</td>
                        <td>est12345</td>
                      </tr>
                      <tr>
                        <td>21/11/2025 19:48</td>
                        <td>Actualizó la categoría "Charlas académicas"</td>
                        <td>Categorías</td>
                        <td>admin@usivent</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

              </div>

            </div><!-- /card-body -->
          </div><!-- /card principal -->

        </div><!-- /col contenido -->

      </div><!-- /row -->
    </div><!-- /container-fluid -->

  </section>

</main>

<style>
  .table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.03) !important;
  }
</style>

<?php include 'layout/footer.php'; ?>
