<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Models/eventoModel.php';
require_once __DIR__ . '/../app/db/connection.php';


// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}



$pdo = (new Connection())->connect();

// Categorías
$stmt = $pdo->query("SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre ASC");
$categorias = $stmt->fetchAll();

// Expositores
$stmtExp = $pdo->query("SELECT id, nombre FROM expositores WHERE estado = 1 ORDER BY nombre ASC");
$expositores = $stmtExp->fetchAll(PDO::FETCH_ASSOC);
include 'layout/header.php';

// Validar ID
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("ID de evento no válido.");
}

$id = intval($_GET["id"]);

// Expositores ya asociados a este evento
$sqlExpEvento = "SELECT expositor_id FROM eventos_expositores WHERE evento_id = :id";
$stmtExpEvento = $pdo->prepare($sqlExpEvento);
$stmtExpEvento->execute([':id' => $id]);
$expositoresSeleccionados = $stmtExpEvento->fetchAll(PDO::FETCH_COLUMN);
if (!$expositoresSeleccionados) {
    $expositoresSeleccionados = [];
}

// Instanciar modelo
$eventoModel = new Evento();
$evento = $eventoModel->obtenerPorId($id);

if (!$evento) {
    die("No se encontró el evento.");
}

if (!$evento) {
    die("No se encontró el evento.");
}

// Formatos
$fecha_inicio = date("Y-m-d\TH:i", strtotime($evento['fecha_hora_inicio']));
$fecha_final = $evento['fecha_hora_final']
    ? date("Y-m-d\TH:i", strtotime($evento['fecha_hora_final']))
    : "";
?>

<!-- Choices.js CSS -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>

<style>
  /* ==== ESTILO DEL SELECT CON CHOICES (modalidad) ==== */
  .choices__inner {
      background-color: #111 !important;
      border: 1px solid rgba(255,255,255,0.25) !important;
      color: #fff !important;
      border-radius: 8px !important;
      padding: 8px 12px !important;
      min-height: 48px !important;
      font-size: 0.95rem;
  }

  .choices__placeholder {
      color: rgba(255,255,255,0.6) !important;
      opacity: 1 !important;
  }

  .choices__inner:hover {
      border-color: #fa9b0b !important;
  }

  .choices.is-focused .choices__inner,
  .choices.is-open .choices__inner {
      border: 1px solid #fa9b0b !important;
      box-shadow: 0 0 6px rgba(250,155,11,0.45) !important;
  }

  .choices[data-type*="select-one"]::after {
      border-color: #fa9b0b transparent transparent !important;
      right: 12px;
  }
  .choices[data-type*="select-one"].is-open::after {
      border-color: transparent transparent #fa9b0b !important;
  }

  .choices__list--dropdown,
  .choices__list[role="listbox"] {
      background-color: #111 !important;
      border: 1px solid rgba(255,255,255,0.15) !important;
      color: #fff !important;
  }

  .choices__list--dropdown .choices__item {
      padding: 10px 12px !important;
      color: #fff !important;
  }

  .choices__list--dropdown .choices__item:hover {
      background-color: rgba(250,155,11,0.18) !important;
      color: #fa9b0b !important;
  }

  .choices__item--selectable.is-highlighted {
      background-color: rgba(250,155,11,0.25) !important;
      color: #fa9b0b !important;
  }
</style>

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
              $active = 'editar_evento';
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
                <h3 class="mb-1 text-white">Editar evento</h3>
                <p class="mb-0" style="color: #fa9b0b;">
                  Actualiza los datos del evento seleccionado.
                </p>
              </div>

              <span class="badge rounded-pill"
                    style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
                <i class="bi bi-pencil-square me-1"></i> Edición
              </span>
            </div>

            <!-- FORMULARIO -->
            <form action="evento_actualizar.php" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="id" value="<?= $evento['id']; ?>">

              <!-- BLOQUE 1: INFORMACIÓN GENERAL -->
              <div class="mb-4 p-3 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <!-- Título -->
                <div class="mb-3">
                  <label class="form-label text-white">Título del evento</label>
                  <input type="text"
                         name="titulo"
                         class="form-control bg-dark text-white border-secondary"
                         required
                         value="<?= htmlspecialchars($evento['titulo']); ?>">
              <input type="hidden" name="foto_url_actual" value="<?= htmlspecialchars
              ($exp['foto_url'] ?? '') ?>">
              <!-- Título -->
              <div class="mb-3">
                <label class="form-label text-white">Título del evento</label>
                <input type="text" name="titulo" class="form-control" required
                       value="<?= htmlspecialchars($evento['titulo']); ?>">
              </div>

              <!-- Descripción -->
              <div class="mb-3">
                <label class="form-label text-white">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3"><?= $evento['descripcion']; ?></textarea>
              </div>

              <!-- Contenido HTML -->
              <div class="mb-3">
                <label class="form-label text-white">Contenido HTML</label>
                <textarea name="contenido_html" class="form-control" rows="6"><?= $evento['contenido_html']; ?></textarea>
              </div>
              <!-- Expositores -->
              <div class="mb-3">
                        <label class="form-label text-white">Expositores del evento</label>

                        <select
                          id="expositores_select"
                          name="expositores[]"
                          class="form-control bg-dark text-white border-secondary"
                          multiple
                        >
                          <?php if (!empty($expositores)): ?>
                            <?php foreach ($expositores as $exp): ?>
                              <option value="<?= $exp['id'] ?>">
                                <?= htmlspecialchars($exp['nombre'], ENT_QUOTES, 'UTF-8') ?>
                              </option>
                            <?php endforeach; ?>
                          <?php else: ?>
                            <option value="">No hay expositores activos</option>
                          <?php endif; ?>
                        </select>

                        <small style="color:#ffffff;">
                          Puedes seleccionar uno o varios expositores.
                        </small>
                      </div>

              <!-- Modalidad -->
              <div class="mb-3">
                <label class="form-label text-white">Modalidad del evento</label>
                <select name="modalidad" class="form-select">
                  <option value="presencial" <?= $evento['modalidad'] == 'presencial' ? 'selected' : '' ?>>Presencial</option>
                  <option value="virtual" <?= $evento['modalidad'] == 'virtual' ? 'selected' : '' ?>>Virtual</option>
                </select>
              </div>

              <!-- Fechas -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label text-white">Fecha y hora de inicio</label>
                  <input type="datetime-local" name="fecha_hora_inicio" class="form-control"
                         value="<?= $fecha_inicio ?>" required>
                </div>

                <!-- Descripción -->
                <div class="mb-3">
                  <label class="form-label text-white">Descripción breve</label>
                  <textarea name="descripcion"
                            id="descripcion"
                            class="form-control bg-dark text-white border-secondary"
                            rows="3"><?= htmlspecialchars($evento['descripcion']); ?></textarea>
                </div>

                <!-- Contenido HTML -->
                <div class="mb-3">
                  <label class="form-label text-white">Contenido HTML</label>
                  <textarea name="contenido_html"
                            id="contenido_html"
                            class="form-control bg-dark text-white border-secondary"
                            rows="6"><?= htmlspecialchars($evento['contenido_html']); ?></textarea>
                  <small style="color: rgba(255,255,255,0.75);">
                    Aquí puedes incluir agenda detallada, programa, requisitos, etc.
                  </small>
                </div>

              </div>

              <!-- BLOQUE 2: DETALLES DEL EVENTO -->
              <div class="mb-4 p-3 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <!-- Modalidad (con Choices) -->
                <div class="mb-3">
                  <label class="form-label text-white">Modalidad del evento</label>
                  <select id="modalidad_select"
                          name="modalidad"
                          class="form-control bg-dark text-white border-secondary">
                    <option value="presencial" <?= $evento['modalidad'] == 'presencial' ? 'selected' : '' ?>>
                      Presencial
                    </option>
                    <option value="virtual" <?= $evento['modalidad'] == 'virtual' ? 'selected' : '' ?>>
                      Virtual
                    </option>
                  </select>
                </div>

                <!-- Fechas -->
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label class="form-label text-white">Fecha y hora de inicio</label>
                    <input type="datetime-local"
                           name="fecha_hora_inicio"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= $fecha_inicio ?>"
                           required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-white">Fecha y hora final</label>
                    <input type="datetime-local"
                           name="fecha_hora_final"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= $fecha_final ?>">
                  </div>
                </div>

                <!-- Lugar -->
                <div class="mb-3">
                  <label class="form-label text-white">Lugar del evento</label>
                  <input type="text"
                         name="lugar"
                         class="form-control bg-dark text-white border-secondary"
                         value="<?= htmlspecialchars($evento['lugar']); ?>">
                </div>

                <!-- Mensaje bienvenida -->
                <div class="mb-3">
                  <label class="form-label text-white">Mensaje de bienvenida</label>
                  <textarea name="mensaje_bienvenida"
                            id="mensaje_bienvenida"
                            class="form-control bg-dark text-white border-secondary"
                            rows="4"><?= htmlspecialchars($evento['mensaje_bienvenida']); ?></textarea>
                </div>

              </div>

              <!-- Botones -->
              <div class="d-flex align-items-center">
                <button type="submit"
                        class="btn px-4 fw-semibold text-white"
                        style="background-color:#fa9b0b; border-color:#fa9b0b;">
                  <i class="bi bi-save me-1"></i> Actualizar evento
                </button>

                <a href="principal_eventos.php" class="btn btn-outline-light ms-2">
                  <i class="bi bi-arrow-left"></i> Cancelar
                </a>
              </div>

            </form>

          </div>
        </div>

      </div><!-- col contenido -->

    </div><!-- row -->
  </div><!-- container-fluid -->

</section>

</main>

<!-- Choices.js JS -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modSelect = document.getElementById('modalidad_select');
  if (modSelect) {
    new Choices(modSelect, {
      searchEnabled: false,
      placeholder: true,
      placeholderValue: '-- Seleccionar modalidad --',
      itemSelectText: '',
      shouldSort: false
    });
  }
});
</script>

<!-- TinyMCE (mismo que en crear evento) -->
<script src="https://cdn.tiny.cloud/1/ho2qd6hfdopja7l3zebaxfjfxhfbpaow7t0hhxu8q5818hgm/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<script>
try {
  if (typeof tinymce !== 'undefined') {
    tinymce.init({
      selector: '#descripcion, #contenido_html, #mensaje_bienvenida',
      plugins: 'lists link code autolink',
      toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright | link | code',
      height: 260,
      menubar: false,
      statusbar: true,
      branding: false,
      skin: 'oxide-dark',
      content_css: 'dark'
    });
  }
} catch (err) { console.error(err); }
</script>

<?php include 'layout/footer.php'; ?>
