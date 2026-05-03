<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';
require_once __DIR__ . '/../app/Models/categoriaModel.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

include 'layout/header.php';

// Validar ID
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    die("ID de categoría no válido.");
}

$id = intval($_GET["id"]);

// Instanciar modelo
$categoriaModel = new Categoria();

// Obtener datos
$datos = $categoriaModel->obtenerPorId($id);

if (!$datos) {
    die("No se encontró la categoría.");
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
        <div class="card h-100 border-0 shadow-lg rounded-4"
             style="background: rgba(25, 20, 20, 0.96); color: #fff;">
          <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="mb-0 text-uppercase small">Panel administrador</h6>
              <span class="badge" style="background:#fa9b0b; color:#000;">
                USIVENT
              </span>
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

            <!-- ENCABEZADO -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
              <div>
                <h3 class="mb-1 text-white">Detalles de la categoría</h3>
                <p class="mb-0" style="color: #fa9b0b;">
                  Visualiza toda la información de la categoría seleccionada.
                </p>
              </div>

              <span class="badge rounded-pill"
                    style="background: rgba(250, 155, 11, 0.15); border: 1px solid #fa9b0b; color:#fa9b0b;">
                <i class="bi bi-eye-fill me-1"></i> Vista
              </span>
            </div>

            <!-- DETALLES -->
            <div class="mb-3">
              <label class="form-label text-white">Nombre</label>
              <div class="form-control bg-dark text-white border-secondary">
                <?= htmlspecialchars($datos['nombre']); ?>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label text-white">Descripción</label>
              <div class="form-control bg-dark text-white border-secondary" style="min-height: 100px;">
                <?= nl2br(htmlspecialchars($datos['descripcion'])); ?>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label text-white">Contenido HTML</label>
              <div class="form-control bg-dark text-white border-secondary"
                   style="min-height: 150px; white-space: pre-wrap;">
                <?= htmlspecialchars($datos['contenido_html']); ?>
              </div>
            </div>

            <!-- BOTONES -->
            <a href="categoria_editar.php?id=<?= $datos['id']; ?>"
               class="btn px-4 fw-semibold text-white"
               style="background:#fa9b0b; border-color:#fa9b0b;">
              <i class="bi bi-pencil-square me-1"></i> Editar
            </a>

            <a href="categorias_views.php"
               class="btn btn-outline-light ms-2 px-4">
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
