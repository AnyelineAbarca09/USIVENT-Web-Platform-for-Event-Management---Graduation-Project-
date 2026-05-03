<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Models/eventoModel.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


include 'layout/header.php';

// Validar ID
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("ID de evento no válido.");
}

$id = intval($_GET["id"]);

// Instanciar modelo
$eventoModel = new Evento();

// Obtener datos
$evento = $eventoModel->obtenerPorId($id);

if (!$evento) {
    die("No se encontró el evento.");
}

// Formatos bonitos
$fecha_inicio = date("Y-m-d", strtotime($evento['fecha_hora_inicio']));
$hora_inicio  = date("H:i", strtotime($evento['fecha_hora_inicio']));

$fecha_final = $evento['fecha_hora_final']
    ? date("Y-m-d H:i", strtotime($evento['fecha_hora_final']))
    : "No definida";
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
              <span class="badge" style="background:#fa9b0b; color:#000;">USIVENT</span>
            </div>

            <hr class="border-secondary opacity-50">

            <?php
              $active = 'ver_evento';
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

            <!-- ENCABEZADO -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
              <div>
                <h3 class="mb-1 text-white">Detalles del Evento</h3>
                <p class="mb-0" style="color: #fa9b0b;">
                  Visualiza toda la información relacionada al evento seleccionado.
                </p>
              </div>

              <span class="badge rounded-pill"
                    style="background: rgba(250,155,11,0.15); border: 1px solid #fa9b0b; color:#fa9b0b;">
                <i class="bi bi-eye-fill me-1"></i> Vista
              </span>
            </div>

            <!-- DATOS DEL EVENTO -->

            <!-- BLOQUE 1 -->
            <div class="mb-4 p-3 rounded-4"
                 style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

              <!-- Título -->
              <div class="mb-3">
                <label class="form-label text-white">Título del evento</label>
                <div class="form-control bg-dark text-white border-secondary">
                  <?= htmlspecialchars($evento['titulo']); ?>
                </div>
              </div>

              <!-- Descripción -->
              <div class="mb-3">
                <label class="form-label text-white">Descripción</label>
                <div class="form-control bg-dark text-white border-secondary" style="min-height: 100px;">
                  <?= nl2br(htmlspecialchars($evento['descripcion'])); ?>
                </div>
              </div>

            </div>

            <!-- BLOQUE 2: FECHAS Y LUGAR -->
            <div class="mb-4 p-3 rounded-4"
                 style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

              <div class="row mb-3">

                <div class="col-md-4">
                  <label class="form-label text-white">Fecha inicio</label>
                  <div class="form-control bg-dark text-white border-secondary">
                    <?= $fecha_inicio ?>
                  </div>
                </div>

                <div class="col-md-4">
                  <label class="form-label text-white">Hora inicio</label>
                  <div class="form-control bg-dark text-white border-secondary">
                    <?= $hora_inicio ?>
                  </div>
                </div>

                <div class="col-md-4">
                  <label class="form-label text-white">Lugar</label>
                  <div class="form-control bg-dark text-white border-secondary">
                    <?= htmlspecialchars($evento['lugar'] ?? 'No definido'); ?>
                  </div>
                </div>

              </div>

              <!-- Fecha final -->
              <div class="mb-3">
                <label class="form-label text-white">Fecha y hora final</label>
                <div class="form-control bg-dark text-white border-secondary">
                  <?= $fecha_final ?>
                </div>
              </div>

            </div>

            <!-- BLOQUE 3: CONTENIDO HTML -->
            <div class="mb-4 p-3 rounded-4"
                 style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

              <label class="form-label text-white">Contenido HTML</label>
              <div class="form-control bg-dark text-white border-secondary"
                   style="min-height: 150px; white-space: pre-wrap;">
                <?= htmlspecialchars($evento['contenido_html']); ?>
              </div>

            </div>

            <!-- BOTONES -->
            <a href="evento_editar.php?id=<?= $evento['id']; ?>"
               class="btn px-4 fw-semibold text-white"
               style="background:#fa9b0b; border-color:#fa9b0b;">
              <i class="bi bi-pencil-square me-1"></i> Editar
            </a>

            <a href="principal_eventos.php" class="btn btn-outline-light ms-2 px-4">
              <i class="bi bi-arrow-left"></i> Volver
            </a>

          </div>
        </div>

      </div><!-- col contenido -->

    </div><!-- row -->
  </div><!-- container-fluid -->

</section>

</main>

<?php include 'layout/footer.php'; ?>
