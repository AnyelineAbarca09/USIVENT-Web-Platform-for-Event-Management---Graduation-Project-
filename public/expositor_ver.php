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
            <div class="card-body p-4">

              <!-- Volver -->
              <a href="expositores_index.php"
                 class="btn btn-sm btn-outline-light mb-3">
                <i class="bi bi-chevron-left me-1"></i> Volver
              </a>

              <?php if (!$exp): ?>

                <div class="alert alert-warning mb-0">
                  Expositor no encontrado.
                </div>

              <?php else: ?>

                <!-- ENCABEZADO CON FOTO Y DATOS -->
                <div class="d-flex align-items-center gap-4 mb-4">

                  <!-- FOTO DEL EXPOSITOR -->
                  <?php if (!empty($exp['foto_url'])): ?>
                    <img src="<?= htmlspecialchars($exp['foto_url']) ?>"
                         alt="foto expositor"
                         style="
                           width:110px;
                           height:110px;
                           border-radius:50%;
                           object-fit:cover;
                           border:2px solid rgba(255,255,255,0.25);
                         ">
                  <?php else: ?>
                    <div style="
                          width:110px;
                          height:110px;
                          border-radius:50%;
                          border:2px dashed rgba(255,255,255,0.25);
                          display:flex;
                          align-items:center;
                          justify-content:center;
                          font-size:2rem;
                          color:rgba(255,255,255,0.4);
                        ">
                      <i class="bi bi-person"></i>
                    </div>
                  <?php endif; ?>

                  <!-- TEXTO DEL EXPOSITOR -->
                  <div>
                    <h3 class="mb-1" style="color:#fa9b0b; font-weight:600;">
                      <?= htmlspecialchars($exp['nombre']) ?>
                    </h3>

                    <div class="small"
                         style="color:rgba(255,255,255,0.65); font-size:0.95rem;">
                      <?= htmlspecialchars($exp['cargo'] ?? '') ?>
                      <?php if (!empty($exp['cargo']) && !empty($exp['organizacion'])): ?>
                        —
                      <?php endif; ?>
                      <?= htmlspecialchars($exp['organizacion'] ?? '') ?>
                    </div>
                  </div>

                </div>

                <!-- DETALLES -->
                <div class="mb-3">
                  <span class="text-uppercase small"
                        style="color:rgba(255,255,255,0.65);">
                    Email
                  </span>
                  <div>
                    <?php if (!empty($exp['email'])): ?>
                      <a href="mailto:<?= htmlspecialchars($exp['email']) ?>"
                         style="color:#fa9b0b; text-decoration:none;">
                        <?= htmlspecialchars($exp['email']) ?>
                      </a>
                    <?php else: ?>
                      <span class="text-muted">No definido</span>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="mb-3">
                  <span class="text-uppercase small"
                        style="color:rgba(255,255,255,0.65);">
                    Biografía
                  </span>
                  <div class="mt-1"
                       style="background:rgba(0,0,0,0.35); border-radius:8px; padding:10px 12px;">
                    <?= nl2br(htmlspecialchars($exp['bio'] ?? '')) ?: '<span class="text-muted">Sin biografía registrada.</span>' ?>
                  </div>
                </div>

                <div class="mb-4">
                  <span class="text-uppercase small"
                        style="color:rgba(255,255,255,0.65);">
                    Creado en
                  </span>
                  <div>
                    <?= htmlspecialchars($exp['creado_en'] ?? '-') ?>
                  </div>
                </div>

                <!-- BOTONES ACCIÓN -->
                <div class="d-flex flex-wrap gap-2 mt-2">
                  <a href="expositor_editar.php?id=<?= htmlspecialchars($exp['id']) ?>"
                     class="btn px-4 fw-semibold text-white"
                     style="background:#fa9b0b; border-color:#fa9b0b;">
                    <i class="bi bi-pencil me-1"></i> Editar
                  </a>

                  <a href="expositor_eliminar.php?id=<?= htmlspecialchars($exp['id']) ?>"
                     class="btn btn-danger px-4"
                     onclick="return confirm('¿Eliminar expositor?');">
                    <i class="bi bi-trash me-1"></i> Eliminar
                  </a>
                </div>

              <?php endif; ?>

            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</main>

<?php include 'layout/footer.php'; ?>
