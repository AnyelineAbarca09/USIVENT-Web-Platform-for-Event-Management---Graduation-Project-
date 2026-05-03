<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}


require_once __DIR__ . '/../app/db/connection.php';
$pdo = (new Connection())->connect();

// Traer eventos activos de la BD
$sql = "
    SELECT 
        id,
        titulo,
        fecha_hora_inicio,
        fecha_hora_final,
        modalidad,
        estado
    FROM eventos
    WHERE estado = 1
    ORDER BY fecha_hora_inicio ASC
";
$stmt = $pdo->query($sql);
$eventos = $stmt->fetchAll();

// Construcción del array para JS
$eventosJs = [];

foreach ($eventos as $ev) {
    $start = $ev['fecha_hora_inicio'] 
        ? str_replace(' ', 'T', $ev['fecha_hora_inicio']) 
        : null;

    $end = $ev['fecha_hora_final'] 
        ? str_replace(' ', 'T', $ev['fecha_hora_final']) 
        : null;

    $eventosJs[] = [
        'id'    => (int)$ev['id'],
        'title' => $ev['titulo'],
        'start' => $start,
        'end'   => $end,
        'extendedProps' => [
            'modalidad' => $ev['modalidad'],
        ],
    ];
}

include 'layout/header.php';
?>

<!-- ==================== FULLCALENDAR EN ESPAÑOL ===================== -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>

<!-- ===================== ESTILO DARK USIVENT ======================== -->
<style>
.fc {
  background-color: #212529 !important;
  color: #ffffff !important;
}

/* Titular del mes */
.fc-toolbar-title {
  color: #ffffff !important;
  text-transform: capitalize !important; /* Diciembre */
}

/* Botones */
.fc-button {
  background-color: #343a40 !important;
  border: none !important;
  color: #ffffff !important;
}
.fc-button:hover {
  background-color: #fa9b0b !important;
  color: #000 !important;
}

/* Encabezado días */
.fc-col-header-cell {
  background-color: #0e0f12 !important;
  border-color: #3a3f44 !important;
}
.fc-col-header-cell-cushion {
  color: #ffffff !important;
  font-weight: 600;
}

/* Celdas */
.fc-daygrid-day {
  background-color: #212529 !important;
  border-color: #3a3f44 !important;
}
.fc-daygrid-day:hover {
  background-color: #2b3035 !important;
}

/* Eventos */
.fc-event {
  background-color: #fa9b0b !important;
  border-color: #fa9b0b !important;
  color: #ffffff !important;
  font-weight: 600;
  padding: 2px 4px;
  border-radius: 6px;
}
.fc-daygrid-day-number {
  color: #fa9b0b !important;
  font-weight: 700 !important;
}
.fc-daygrid-day:hover .fc-daygrid-day-number {
  color: #ffb86b !important; /* un naranja más claro */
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
              $active = 'calendar';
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

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
              <div>
                <h3 class="mb-1 text-white">Calendario de eventos</h3>
                <p class="mb-0" style="color: #fa9b0b;">
                  Visualiza y gestiona las fechas de todos los eventos registrados en USIVENT.
                </p>
              </div>

              <span class="badge rounded-pill"
                    style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
                <i class="bi bi-calendar-week me-1"></i> Vista calendario
              </span>
            </div>

            <div class="p-3 rounded-4 mb-2"
                 style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

              <div id="calendar"
                   style="background:#212529; border-radius:16px; padding:10px; color:#fff;">
              </div>

            </div>

          </div>
        </div>

      </div><!-- col -->

    </div><!-- row -->
  </div><!-- container -->

</section>

</main>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalEvento" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background:#1b1b1b; color:white; border:1px solid #fa9b0b;">
      
      <div class="modal-header" style="border-bottom:1px solid #fa9b0b;">
        <h5 class="modal-title" id="modalEventoTitulo" style="color: white;"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p><strong>Modalidad:</strong> <span id="modalEventoModalidad"></span></p>
        <p><strong>Inicio:</strong> <span id="modalEventoInicio"></span></p>
        <p><strong>Finaliza:</strong> <span id="modalEventoFin"></span></p>
      </div>

      <div class="modal-footer" style="border-top:1px solid #fa9b0b;">
        <a id="modalEventoLink" href="#" class="btn btn-warning text-dark fw-semibold">
          Ver evento
        </a>
      </div>

    </div>
  </div>
</div>

<!-- ===================== FULLCALENDAR SCRIPT ===================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {

  var eventos = <?php echo json_encode($eventosJs, JSON_UNESCAPED_UNICODE); ?>;
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    locale: 'es',   // idioma español
    initialView: 'dayGridMonth',

    buttonText: {
      today: 'Hoy',
      month: 'Mes',
      week: 'Semana',
      day: 'Día'
    },

    height: 'auto',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },

    events: eventos,

    eventClick: function(info) {
      document.getElementById('modalEventoTitulo').innerText = info.event.title;
      document.getElementById('modalEventoModalidad').innerText = info.event.extendedProps.modalidad;
      document.getElementById('modalEventoInicio').innerText =
        info.event.start ? info.event.start.toLocaleString() : "No definido";
      document.getElementById('modalEventoFin').innerText =
        info.event.end ? info.event.end.toLocaleString() : "No definido";

      document.getElementById('modalEventoLink')
        .setAttribute('href', 'plantilla_evently.php?id=' + info.event.id);

      var modal = new bootstrap.Modal(document.getElementById('modalEvento'));
      modal.show();
    }
  });

  calendar.render();
});
</script>

<?php include 'layout/footer.php'; ?>
