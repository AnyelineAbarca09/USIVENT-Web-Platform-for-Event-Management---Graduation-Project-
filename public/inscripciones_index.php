<?php 
session_start();

require_once __DIR__ . '/../app/db/connection.php';
$pdo = (new Connection())->connect();

// filtros desde GET
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$evento_id = isset($_GET['evento_id']) && $_GET['evento_id'] !== '' ? (int)$_GET['evento_id'] : null;
$fecha = isset($_GET['fecha']) && $_GET['fecha'] !== '' ? $_GET['fecha'] : null; // formato YYYY-MM-DD

// obtener lista de eventos para el filtro
$stmtEv = $pdo->query("SELECT id, titulo FROM eventos WHERE estado = 1 ORDER BY fecha_hora_inicio DESC");
$eventos = $stmtEv->fetchAll(PDO::FETCH_ASSOC);

// construir query de inscripciones (solo activas)
$sql = "SELECT i.id, i.evento_id, i.usuario_id, i.nombre, i.email, i.idUsuario, i.fecha_inscripcion, e.titulo AS evento_titulo
        FROM inscripciones i
        LEFT JOIN eventos e ON e.id = i.evento_id
        WHERE i.estado = 1";
$params = [];

if ($q !== '') {
    $sql .= " AND (i.nombre LIKE :q_nombre OR i.email LIKE :q_email)";
    $params[':q_nombre'] = "%{$q}%";
    $params[':q_email']  = "%{$q}%";
}

if ($evento_id !== null) {
    $sql .= " AND i.evento_id = :evento_id";
    $params[':evento_id'] = $evento_id;
}

if ($fecha) {
    // filtrar por fecha (date part of timestamp)
    $sql .= " AND DATE(i.fecha_inscripcion) = :fecha";
    $params[':fecha'] = $fecha;
}

$sql .= " ORDER BY i.fecha_inscripcion DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'layout/header.php';
?>

<!-- Choices.js CSS -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>

<!-- ESTILOS PERSONALIZADOS PARA FILTROS OSCUROS + NARANJA -->
<style>
  /* Inputs y selects generales del filtro (modo oscuro) */
  .filter-dark .form-control,
  .filter-dark .form-select {
      background-color: #111 !important;
      color: #fff !important;
      border: 1px solid rgba(255,255,255,0.25) !important;
      border-radius: 8px !important;
  }

  .filter-dark .form-control::placeholder {
      color: rgba(255,255,255,0.6) !important;
      opacity: 1 !important;
  }

  .filter-dark .form-control:focus,
  .filter-dark .form-select:focus {
      border-color: #fa9b0b !important;
      box-shadow: 0 0 6px rgba(250,155,11,0.45) !important;
  }

  /* ===== ESTILO Choices.js (igual que categoría/expositores) ===== */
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

  /* Flecha naranja para select-one (eventos) */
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

  /* Input interno de Choices para que no salga blanco */
  .choices__input {
      background-color: transparent !important;
      color: #fff !important;
      border: none !important;
      box-shadow: none !important;
  }
  .choices__input::placeholder {
      color: rgba(255,255,255,0.6) !important;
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

        <aside class="col-lg-3 col-md-4">
          <div class="card h-100 border-0 shadow-lg rounded-4" style="background: rgba(25,20,20,0.96); color:#fff;">
            <div class="card-body p-3">
              <?php $active = 'inscripciones'; include 'layout/sidebar_admin.php'; ?>
            </div>
          </div>
        </aside>

        <div class="col-lg-9 col-md-8">
          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96);">
            <div class="card-body p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0 text-white">Inscripciones</h3>
                <small class="text-muted">Mostrando solo activas</small>
              </div>

              <!-- FILTROS -->
              <form method="GET" class="row g-2 mb-3 filter-dark">
                <div class="col-md-5">
                  <input type="search"
                         name="q"
                         value="<?= htmlspecialchars($q) ?>"
                         class="form-control"
                         placeholder="Buscar por nombre o email">
                </div>
                <div class="col-md-3">
                  <select name="evento_id"
                          id="evento_select"
                          class="form-select">
                    <option value="">Todos los eventos</option>
                    <?php foreach ($eventos as $ev): ?>
                      <option value="<?= $ev['id'] ?>" <?= ($evento_id === (int)$ev['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ev['titulo']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-2">
                  <input type="date"
                         name="fecha"
                         value="<?= htmlspecialchars($fecha ?? '') ?>"
                         class="form-control">
                </div>
                <div class="col-md-2 d-grid">
                  <button class="btn btn-warning text-dark fw-semibold"
                   style="background-color:#fa9b0b; border-color:#fa9b0b;">
                  Filtrar</button>
                </div>
              </form>

              <!-- TABLA -->
              <div class="p-3 rounded-4"
                   style="background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.05);">

                <div class="table-responsive">
                  <table class="table table-dark table-hover align-middle mb-0"
                         style="background: rgba(10,10,10,0.95);">
                    <thead style="background: rgba(255,255,255,0.03);">
                      <tr>
                        <th style="width:40px;">ID</th>
                        <th style="width:180px;">Fecha</th>
                        <th>Evento</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Origen</th>
                        <th style="width:120px;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (empty($inscripciones)): ?>
                        <tr>
                          <td colspan="7" class="text-center text-muted py-4">
                            No se encontraron inscripciones con esos filtros.
                          </td>
                        </tr>
                      <?php else: ?>
                        <?php foreach ($inscripciones as $row): ?>
                          <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><small class="text-white" ><?= htmlspecialchars($row['fecha_inscripcion']) ?></small></td>
                            <td><?= htmlspecialchars($row['evento_titulo']) ?></td>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= $row['usuario_id'] ? 'Cuenta #' . htmlspecialchars($row['usuario_id']) : 'Invitado' ?></td>
                            <td>
                              <a href="inscripcion_ver.php?id=<?= urlencode($row['id']) ?>"
                                 class="btn btn-sm btn-outline-light">
                                Ver
                              </a>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>

              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<!-- Choices.js JS -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const evSelect = document.getElementById('evento_select');
  if (evSelect) {
    new Choices(evSelect, {
      searchEnabled: true,
      placeholder: true,
      placeholderValue: 'Todos los eventos',
      itemSelectText: '',
      shouldSort: false
    });
  }
});
</script>

<?php include 'layout/footer.php'; ?>
