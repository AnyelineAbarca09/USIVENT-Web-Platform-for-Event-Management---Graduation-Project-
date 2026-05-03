<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

include 'layout/header.php';
require_once __DIR__ . '/../app/Controller/expositorController.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;  
$controller = new ExpositorController();
$exp = $controller->getById($id);
?>

<main class="main">
  <section class="section"
    style="
      padding-top:130px;
      padding-bottom:60px;
      min-height:70vh;
      background:linear-gradient(135deg,#0b0b10,#1c0f0f,#4a0f00,#fa9b0b);
    ">

    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <div class="card border-0 shadow-lg rounded-4"
               style="background:rgba(15,10,10,0.96); color:#fff;">
            
            <!-- 👇 AHORA TODO TIENE LA MISMA SEPARACIÓN -->
            <div class="card-body" style="padding:40px 45px;">

              <a href="expositores_index.php"
                 class="btn btn-sm btn-outline-light mb-4">
                 <i class="bi bi-chevron-left me-1"></i> Volver
              </a>

              <?php if (!$exp): ?>
                <div class="alert alert-warning">Expositor no encontrado.</div>
              <?php else: ?>

                <!-- TÍTULO -->
                <h3 class="mb-2 text-white">Editar expositor</h3>
                <p class="mb-4" style="color:#fa9b0b;">Modifica la información del expositor seleccionado.</p>

                <form action="expositor_actualizar.php" method="POST" enctype="multipart/form-data">
                  <input type="hidden" name="id" value="<?= htmlspecialchars($exp['id']) ?>">
                  <input type="hidden" name="foto_url_actual" value="<?= htmlspecialchars($exp['foto_url'] ?? '') ?>">

                  <!-- Nombre -->
                  <div class="mb-4">
                    <label class="form-label text-white">Nombre completo</label>
                    <input type="text"
                           name="nombre"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= htmlspecialchars($exp['nombre']) ?>"
                           required>
                  </div>

                  <!-- Cargo -->
                  <div class="mb-4">
                    <label class="form-label text-white">Cargo / Título</label>
                    <input type="text"
                           name="cargo"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= htmlspecialchars($exp['cargo'] ?? '') ?>">
                  </div>

                  <!-- Organización -->
                  <div class="mb-4">
                    <label class="form-label text-white">Organización</label>
                    <input type="text"
                           name="organizacion"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= htmlspecialchars($exp['organizacion'] ?? '') ?>">
                  </div>

                  <!-- Email -->
                  <div class="mb-4">
                    <label class="form-label text-white">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= htmlspecialchars($exp['email'] ?? '') ?>">
                  </div>

                  <!-- Foto -->
                  <div class="mb-4">
                    <label class="form-label text-white">Foto (URL)</label>
                    <input type="text"
                           name="foto_url"
                           class="form-control bg-dark text-white border-secondary"
                           value="<?= htmlspecialchars($exp['foto_url'] ?? '') ?>">
                  </div>

                  <!-- Imagen portada -->
                  <div class="mb-4">
                    <label class="form-label text-white">Imagen de portada (opcional)</label>
                    <input type="file"
                           name="imagen_portada"
                           id="imagen_portada"
                           class="form-control bg-dark text-white border-secondary"
                           accept="image/*">

                    <?php
                      $fotoActual = $exp['foto_url'] ?? '';
                      $tieneFoto  = !empty($fotoActual);
                    ?>

                    <img id="preview_portada"
                        src="<?= $tieneFoto ? htmlspecialchars($fotoActual) : '' ?>"
                        style="<?= $tieneFoto ? '' : 'display:none;' ?> margin-top:10px; max-width:180px; border-radius:6px; border:1px solid #555;">
                  </div>

                  <!-- Biografía -->
                  <div class="mb-4">
                    <label class="form-label text-white">Biografía</label>
                    <textarea name="bio"
                              class="form-control bg-dark text-white border-secondary"
                              rows="5"><?= htmlspecialchars($exp['bio'] ?? '') ?></textarea>
                  </div>

                  <!-- Estado -->
                  <div class="mb-5 p-4 rounded-4"
                       style="background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.05);">

                    <label class="form-label text-white mb-2">Estado del expositor</label>

                    <div class="form-check form-switch">
                      <input type="checkbox"
                             name="estado"
                             class="form-check-input switch-usivent"
                             id="chkEstadoExp"
                             <?= ((int)($exp['estado'] ?? 1) === 1) ? 'checked' : '' ?>>

                      <label class="form-check-label text-white" for="chkEstadoExp">
                        Expositor activo
                      </label>
                    </div>

                    <small style="color:#fa9b0b;">
                      Si desmarcas esta opción, el expositor no estará disponible para asignarse a nuevos eventos.
                    </small>
                  </div>

                  <!-- BOTONES -->
                  <div class="d-flex justify-content-between pt-3">
                    <a href="expositores_index.php"
                       class="btn btn-outline-light px-4 py-2">
                       <i class="bi bi-x-circle me-1"></i> Cancelar
                    </a>

                    <button type="submit"
                            class="btn px-4 py-2 fw-semibold text-white"
                            style="background:#fa9b0b; border-color:#fa9b0b;">
                      <i class="bi bi-save me-1"></i> Actualizar expositor
                    </button>
                  </div>

                </form>

              <?php endif; ?>

            </div>
          </div>

        </div>
      </div>
    </div>

  </section>
</main>

<!-- ESTILOS DEL SWITCH USIVENT -->
<style>
  .switch-usivent:checked {
      background-color: #fa9b0b !important;
      border-color: #fa9b0b !important;
  }
  .switch-usivent {
      background-color: #444 !important;
      border-color: #777 !important;
      width: 2.6rem;
      height: 1.4rem;
      cursor: pointer;
  }
  .switch-usivent::before {
      background-color: #000 !important;
  }
  .switch-usivent:focus {
      box-shadow: 0 0 0 0.15rem rgba(250, 155, 11, 0.4) !important;
  }
</style>

<?php include 'layout/footer.php'; ?>
