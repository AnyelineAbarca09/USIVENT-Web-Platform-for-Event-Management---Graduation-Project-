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
<style>
  .evento-descripcion {
    color: #fff !important;
    font-size: 20px;
    line-height: 1.5;
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
  }

  .evento-descripcion p {
    margin-bottom: 10px;
  }

  .evento-descripcion strong,
  .evento-descripcion b {
    color: #fa9b0b !important;
    font-weight: 700;
  }

  .evento-descripcion em {
    opacity: 0.9;
  }

  .evento-descripcion * {
    text-shadow: none !important;
  }
</style>

<main class="main">

  <section class="section"
    style="
      padding-top:130px;
      padding-bottom:60px;
      min-height:100vh;
      background:linear-gradient(135deg,#0b0b10,#1c0f0f,#4a0f00,#fa9b0b);
    ">

    <div class="container-fluid">
      <div class="row g-4">

        <!-- SIDEBAR -->
        <aside class="col-lg-3 col-md-4">
          <div class="card h-100 border-0 shadow-lg rounded-4"
               style="background: rgba(25,20,20,0.96); color:#fff;">
            <div class="card-body p-3">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 text-uppercase small">Panel administrador</h6>
                <span class="badge" style="background:#fa9b0b; color:#000;">USIVENT</span>
              </div>
              <hr class="border-secondary opacity-50">
              <?php
                $active = 'expositores';
                include 'layout/sidebar_admin.php';
              ?>
            </div>
          </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="col-lg-9 col-md-8">
          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15,10,10,0.96);">
            <div class="card-body p-4">

              <!-- ENCABEZADO -->
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="mb-1 text-white">Crear nuevo expositor</h3>
                  <p class="mb-0" style="color:#fa9b0b;">
                    Registra un expositor que podrá asignarse a eventos.
                  </p>
                </div>
                <span class="badge rounded-pill"
                      style="background: rgba(250,155,11,0.15); border:1px solid #fa9b0b; color:#fa9b0b;">
                  <i class="bi bi-person-plus me-1"></i> Administrador
                </span>
              </div>

              <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05);">
                <form action="expositor_guardar.php" method="POST" enctype="multipart/form-data">

                  <div class="mb-3">
                    <label class="form-label text-white">Nombre completo</label>
                    <input type="text"
                           name="nombre"
                           class="form-control bg-dark text-white border-secondary"
                           required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label text-white">Cargo / Título</label>
                    <input type="text"
                           name="cargo"
                           class="form-control bg-dark text-white border-secondary">
                  </div>

                  <div class="mb-3">
                    <label class="form-label text-white">Organización</label>
                    <input type="text"
                           name="organizacion"
                           class="form-control bg-dark text-white border-secondary">
                  </div>

                  <div class="mb-3">
                    <label class="form-label text-white">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control bg-dark text-white border-secondary">
                  </div>

                  <div class="mb-3">
                    <label class="form-label text-white">Foto (URL)</label>
                    <input type="text"
                           name="foto_url"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="assets/img/events/ejemplo.jpg">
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

                  <div class="mb-3">
                    <label class="form-label text-white">Biografía</label>
                    <textarea name="bio"
                              class="form-control bg-dark text-white border-secondary"
                              rows="5"></textarea>
                  </div>

                  <div class="mb-4 p-3 rounded-4"
     style="background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05);">

  <label class="form-label text-white mb-2">
    Estado del expositor
  </label>

                  <!-- SWITCH USIVENT -->
                  <div class="form-check form-switch">
                    <input type="checkbox"
                          name="estado"
                          class="form-check-input switch-usivent"
                          id="chkEstadoExp"
                          checked> <!-- Por defecto nuevo expositor está activo -->

                    <label class="form-check-label text-white" for="chkEstadoExp">
                      Expositor activo
                    </label>
                  </div>

                  <small style="color:#fa9b0b;">
                    Si desmarcas esta opción, el expositor no estará disponible para asignarse a nuevos eventos.
                  </small>
                </div>

                <!-- ESTILOS DEL SWITCH USIVENT -->
                <style>
                  /* Switch activado */
                  .switch-usivent:checked {
                      background-color: #fa9b0b !important;
                      border-color: #fa9b0b !important;
                  }

                  /* Switch apagado */
                  .switch-usivent {
                      background-color: #444 !important;
                      border-color: #777 !important;
                      width: 2.6rem;
                      height: 1.4rem;
                      cursor: pointer;
                  }

                  /* Bolita del switch */
                  .switch-usivent::before {
                      background-color: #000 !important;
                  }

                  /* Evita el glow azul */
                  .switch-usivent:focus {
                      box-shadow: 0 0 0 0.15rem rgba(250, 155, 11, 0.4) !important;
                  }
                </style>


                  <div class="d-flex justify-content-between">
                    <a href="expositores_index.php"
                       class="btn btn-outline-light">
                      <i class="bi bi-chevron-left me-1"></i> Volver
                    </a>

                    <button type="submit"
                            class="btn px-4 fw-semibold text-white"
                            style="background:#fa9b0b; border-color:#fa9b0b;">
                      <i class="bi bi-save me-1"></i> Guardar expositor
                    </button>
                  </div>

                </form>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php include 'layout/footer.php'; ?>
