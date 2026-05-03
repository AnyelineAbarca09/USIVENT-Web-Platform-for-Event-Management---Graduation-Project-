<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

// Cargar conexión, categorías y expositores
require_once __DIR__ . '/../app/db/connection.php';
$pdo = (new Connection())->connect();

// Categorías activas
$stmt = $pdo->query("SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre ASC");
$categorias = $stmt->fetchAll();

// Expositores activos
$stmtExp = $pdo->query("SELECT id, nombre FROM expositores WHERE estado = 1 ORDER BY nombre ASC");
$expositores = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

include 'layout/header.php';
?>

<!-- Choices.js CSS -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>

<!-- ESTILOS PERSONALIZADOS -->
<style>
  /* ========= SELECTS CON CHOICES (categoría / expositores / modalidad) ========= */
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

  .choices__list--multiple .choices__item {
      background-color: rgba(250,155,11,0.2) !important;
      border: 1px solid #fa9b0b !important;
      color: #fa9b0b !important;
      font-weight: 600 !important;
      border-radius: 8px !important;
      padding: 4px 8px !important;
      margin-bottom: 3px;
  }

  .choices__button {
      border-left: 1px solid #fa9b0b !important;
      color: #fa9b0b !important;
      opacity: 1 !important;
  }

  .choices__list--dropdown::-webkit-scrollbar {
      width: 6px;
  }
  .choices__list--dropdown::-webkit-scrollbar-thumb {
      background: #fa9b0b;
      border-radius: 4px;
  }

  .choices__input,
  .choices__list--multiple .choices__input {
      background-color: transparent !important;
      color: #fff !important;
      border: none !important;
      box-shadow: none !important;
      margin: 0 !important;
      padding-left: 4px !important;
  }

  .choices__input::placeholder {
      color: rgba(255,255,255,0.6) !important;
      opacity: 1 !important;
  }

  /* ========= CAMPOS OSCUROS GENERALES (inputs / selects) ========= */
  .form-control.bg-dark,
  .form-select.bg-dark {
      background-color: #111 !important;
      border-color: rgba(255,255,255,0.25) !important;
      color: #fff !important;
  }

  .form-control.bg-dark:focus,
  .form-select.bg-dark:focus {
      border-color: #fa9b0b !important;
      box-shadow: 0 0 6px rgba(250,155,11,0.45) !important;
  }

  .form-control.bg-dark::placeholder,
  .form-select.bg-dark::placeholder {
      color: rgba(255,255,255,0.6) !important;
      opacity: 1 !important;
  }

  /* DateTime-local oscuro */
  input[type="datetime-local"].form-control.bg-dark::-webkit-calendar-picker-indicator {
      filter: invert(1);
      cursor: pointer;
  }

  /* File input oscuro */
  .form-control.bg-dark[type="file"] {
      padding: 6px 10px;
  }

  /* ========= BOTONES MARCA USIVENT ========= */
  .btn-usivent-primary {
      background-color:#fa9b0b !important;
      border-color:#fa9b0b !important;
      color:#fff !important;
      font-weight:600;
  }
  .btn-usivent-primary i {
      color:#fff !important;
  }

  .btn-usivent-outline {
      border-color: rgba(255,255,255,0.35) !important;
      color:#fff !important;
  }
  .btn-usivent-outline:hover {
      background: rgba(255,255,255,0.08) !important;
  }

   /* Fondo naranja cuando está activado */
  .switch-usivent:checked {
      background-color: #fa9b0b !important;
      border-color: #fa9b0b !important;
  }

  /* Fondo del switch apagado */
  .switch-usivent {
      background-color: #444 !important;
      border-color: #777 !important;
      width: 2.6rem;
      height: 1.4rem;
      cursor: pointer;
  }

  /* Circulito interno del switch */
  .switch-usivent::before {
      background-color: #000 !important;
  }

  /* Evitar el halo azul al hacer click */
  .switch-usivent:focus {
      box-shadow: 0 0 0 0.15rem rgba(250, 155, 11, 0.4) !important;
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
                $active = 'crear_evento_view';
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
                  <h3 class="mb-1 text-white">Crear nuevo evento</h3>
                  <p class="mb-0" style="color: #fa9b0b;">
                    Completa la información necesaria para publicar un evento en USIVENT.
                  </p>
                </div>

                <span class="badge rounded-pill"
                      style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
                  <i class="bi bi-lightning-charge me-1"></i> Organizador
                </span>
              </div>

              <!-- FORMULARIO -->
              <form action="../app/Controller/creareventoControler.php"
                    method="POST"
                    enctype="multipart/form-data">

                <div class="row g-4">

                  <!-- COLUMNA IZQUIERDA -->
                  <div class="col-lg-7">

                    <!-- Información principal -->
                    <div class="mb-4 p-3 rounded-4"
                         style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                      <div class="mb-3">
                        <label class="form-label text-white">
                          Título del evento <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="titulo"
                               class="form-control bg-dark text-white border-secondary"
                               required>
                      </div>

                      <div class="mb-3">
                        <label class="form-label text-white">
                          Descripción breve <span class="text-danger">*</span>
                        </label>
                        <textarea id="descripcion"
                                  name="descripcion"
                                  class="form-control bg-dark text-white border-secondary"
                                  rows="4"></textarea>
                      </div>

                      <div class="mb-2">
                        <label class="form-label text-white">Contenido HTML (opcional)</label>
                        <textarea id="contenido_html"
                                  name="contenido_html"
                                  class="form-control bg-dark text-white border-secondary"
                                  rows="4"></textarea>
                        <small style="color: #ffffff;">
                          Puedes agregar detalles extendidos del evento.
                        </small>
                      </div>

                    </div>

                    <!-- Mensaje + portada -->
                    <div class="mb-4 p-3 rounded-4"
                         style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                      <div class="mb-3">
                        <label class="form-label text-white">Mensaje de bienvenida (opcional)</label>
                        <textarea id="mensaje_bienvenida"
                                  name="mensaje_bienvenida"
                                  class="form-control bg-dark text-white border-secondary"
                                  rows="3"></textarea>
                      </div>

                      <div class="mb-3">
                        <label class="form-label text-white">Imagen de portada (opcional)</label>
                        <input type="file"
                               name="imagen_portada"
                               id="imagen_portada"
                               class="form-control bg-dark text-white border-secondary"
                               accept="image/*">

                        <img id="preview_portada"
                             src=""
                             style="display:none; margin-top:10px; max-width:180px; border-radius:6px; border:1px solid #555;">
                      </div>

                    </div>

                  </div>

                  <!-- COLUMNA DERECHA -->
                  <div class="col-lg-5">

                    <div class="mb-4 p-3 rounded-4"
                         style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                      <!-- CATEGORÍA -->
                      <div class="mb-3">
                        <label class="form-label text-white">Categoría <span class="text-danger">*</span></label>

                        <select id="categoria_select"
                                name="categoria_id"
                                class="form-control bg-dark text-white border-secondary"
                                required>
                          <option value="">-- Seleccionar categoría --</option>
                          <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>">
                              <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <!-- EXPOSITORES -->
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

                      <!-- Modalidad (Choices) -->
                      <div class="mb-3">
                        <label class="form-label text-white">Modalidad <span class="text-danger">*</span></label>
                        <select id="modalidad_select"
                                name="modalidad"
                                class="form-control bg-dark text-white border-secondary"
                                required>
                          <option value="">-- Seleccionar modalidad --</option>
                          <option value="presencial">Presencial</option>
                          <option value="virtual">Virtual</option>
                        </select>
                      </div>

                      <!-- Fechas -->
                      <div class="mb-3">
                        <label class="form-label text-white">Fecha y hora de inicio <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="fecha_hora_inicio"
                               class="form-control bg-dark text-white border-secondary" required>
                      </div>

                      <div class="mb-3">
                        <label class="form-label text-white">Fecha y hora final</label>
                        <input type="datetime-local" name="fecha_hora_final"
                               class="form-control bg-dark text-white border-secondary">
                      </div>

                      <!-- Lugar -->
                      <div class="mb-3">
                        <label class="form-label text-white">Lugar</label>
                        <input type="text" name="lugar"
                               class="form-control bg-dark text-white border-secondary"
                               placeholder="Ej: Auditorio principal">
                      </div>

                      <!-- Estado del evento -->
                      <div class="mb-4 p-3 rounded-4"
                           style="background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05);">

                        <label class="form-label text-white mb-2">
                          Estado del evento
                        </label>

                        <div class="form-check form-switch">
                          <!-- Por defecto ACTIVO (checked) -->
                          <input type="checkbox"
                                 name="estado"
                                 class="form-check-input switch-usivent"
                                 id="chkEstadoEvento"
                                 checked>

                          <label class="form-check-label text-white" for="chkEstadoEvento">
                            Evento activo (visible en la plataforma)
                          </label>
                        </div>

                        <!-- BOTONES -->
                        <div class="d-flex justify-content-end gap-2 mt-3">
                          <a href="/usivent_project/public/principal_eventos.php"
                             class="btn btn-usivent-outline px-4">
                            Cancelar
                          </a>

                          <button type="submit"
                                  class="btn btn-usivent-primary px-4">
                            <i class="bi bi-save me-1"></i>
                            Guardar evento
                          </button>
                        </div>

                      </div>

                    </div>

                  </div>

                </div><!-- row -->

              </form>

            </div>
          </div>

        </div><!-- FIN COLUMNA -->

      </div>
    </div>

  </section>

</main>

<!-- PREVIEW PORTADA -->
<script>
document.getElementById('imagen_portada').addEventListener('change', function (event) {
    const img = document.getElementById('preview_portada');
    img.style.display = 'block';
    img.src = URL.createObjectURL(event.target.files[0]);
});
</script>

<!-- Choices.js JS -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

  // CATEGORÍA (select-one)
  const catSelect = document.getElementById('categoria_select');
  if (catSelect) {
    new Choices(catSelect, {
      searchEnabled: false,
      placeholder: true,
      placeholderValue: '-- Seleccionar categoría --',
      itemSelectText: '',
      shouldSort: false
    });
  }

  // EXPOSITORES (select-múltiple)
  const expoSelect = document.getElementById('expositores_select');
  if (expoSelect) {
    new Choices(expoSelect, {
      removeItemButton: true,
      placeholder: true,
      placeholderValue: '-- Seleccionar expositores --',
      searchPlaceholderValue: 'Buscar expositores...',
      noResultsText: 'No se encontraron expositores',
      itemSelectText: '',
      shouldSort: false
    });
  }

  // MODALIDAD (select-one)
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

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/ho2qd6hfdopja7l3zebaxfjfxhfbpaow7t0hhxu8q5818hgm/tinymce/7/tinymce.min.js"
        referrerpolicy="origin"></script>

<script>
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
</script>

<?php include 'layout/footer.php'; ?>
