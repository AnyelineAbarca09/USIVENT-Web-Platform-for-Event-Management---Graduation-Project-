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
                <h3 class="mb-1 text-white">Editar categoría</h3>
                <p class="mb-0" style="color: #fa9b0b;">
                  Actualiza los datos de la categoría seleccionada.
                </p>
              </div>

              <span class="badge rounded-pill"
                    style="background: rgba(250, 155, 11, 0.15); border: 1px solid #fa9b0b; color:#fa9b0b;">
                <i class="bi bi-pencil-square me-1"></i> Edición
              </span>
            </div>

            <!-- FORMULARIO -->
            <form action="categoria_actualizar.php" method="POST">

              <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">

              <div class="mb-3">
                <label class="form-label text-white">Nombre de la categoría</label>
                <input type="text"
                       name="nombre"
                       class="form-control bg-dark text-white border-secondary"
                       required
                       value="<?php echo htmlspecialchars($datos['nombre']); ?>">
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Descripción</label>
                <textarea name="descripcion"
                          class="form-control bg-dark text-white border-secondary"
                          rows="3"><?php echo htmlspecialchars($datos['descripcion']); ?></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label text-white">Contenido HTML</label>
                <textarea name="contenido_html"
                          class="form-control bg-dark text-white border-secondary"
                          rows="6"><?php echo htmlspecialchars($datos['contenido_html']); ?></textarea>
              </div>

              <!-- ESTADO CON FORMATO USIVENT -->
             <div class="mb-4 p-3 rounded-4"
            style="background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05);">

            <label class="form-label text-white mb-2">
              Estado de la categoría
            </label>

            <!-- SWITCH -->
            <div class="form-check form-switch">
              <input type="checkbox"
                    name="estado"
                    class="form-check-input switch-usivent"
                    id="chkEstadoCat"
                    <?php echo $datos['estado'] == 1 ? "checked" : ""; ?>>

              <label class="form-check-label text-white" for="chkEstadoCat">
                Categoría activa
              </label>
            </div>

            <small style="color:#fa9b0b;">
              Si desmarcas esta opción, la categoría dejará de estar disponible para nuevos eventos.
            </small>
        </div>

        <!-- ESTILOS DEL SWITCH USIVENT -->
        <style>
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

          /* Evitar el azul al hacer click */
          .switch-usivent:focus {
              box-shadow: 0 0 0 0.15rem rgba(250, 155, 11, 0.4) !important;
          }

      </style>


              <!-- BOTONES -->
              <button type="submit"
                      class="btn px-4 fw-semibold text-white"
                      style="background:#fa9b0b; border-color:#fa9b0b;">
                <i class="bi bi-save me-1"></i> Actualizar categoría
              </button>

              <a href="categorias_views.php"
                 class="btn btn-outline-light ms-2">
                <i class="bi bi-arrow-left"></i> Cancelar
              </a>

            </form>

          </div>
        </div>

      </div><!-- col contenido -->

    </div><!-- row -->
  </div><!-- container-fluid -->

</section>

</main>

<?php include 'layout/footer.php'; ?>
