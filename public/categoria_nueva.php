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
      background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #d45b00);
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

              <?php include 'layout/sidebar_admin.php'; ?>

            </div>
          </div>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="col-lg-9 col-md-8">

          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96);">
            <div class="card-body p-4">

              <!-- Encabezado -->
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="mb-1 text-white">Crear nueva categoría</h3>
                  <p class="mb-0" style="color: #d45b00;">
                    Registra una nueva categoría para organizar los contenidos de USIVENT.
                  </p>
                </div>

                <span class="badge rounded-pill"
                  style="background: rgba(212,91,0,0.15); border: 1px solid #d45b00; color:#ffc107;">
                  <i class="bi bi-folder-plus me-1"></i>Administrador
                </span>
              </div>

              <!-- FORMULARIO -->
              <div class="p-4 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <form action="categoria_guardar.php" method="POST">

                  <!-- Nombre -->
                  <div class="mb-3">
                    <label class="form-label text-white">Nombre de la categoría</label>
                    <input type="text" name="nombre" class="form-control"
                           placeholder="Ej: Tecnología, Marketing..."
                           required>
                  </div>

                  <!-- Descripción -->
                  <div class="mb-3">
                    <label class="form-label text-white">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3"
                              placeholder="Breve descripción de la categoría"></textarea>
                  </div>

                  <!-- Contenido HTML -->
                  <div class="mb-3">
                    <label class="form-label text-white">Contenido en HTML</label>
                    <textarea name="contenido_html" class="form-control" rows="6"
                              placeholder="Contenido extendido en formato HTML"></textarea>
                  </div>

                  <!-- Estado oculto (por defecto Activo) -->
                  <input type="hidden" name="estado" value="1">

                  <!-- Botones -->
                  <div class="d-flex justify-content-between">

                    <a href="categorias_views.php"
                       class="btn btn-outline-light">
                      <i class="bi bi-chevron-left me-1"></i> Volver
                    </a>

                    <button type="submit" class="btn btn-warning text-dark">
                      <i class="bi bi-save me-1"></i> Guardar categoría
                    </button>

                  </div>

                </form>

              </div>

            </div>
          </div>

        </div><!-- /contenido -->

      </div><!-- row -->
    </div><!-- container -->

  </section>

</main>

<?php include 'layout/footer.php'; ?>
