<?php
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

include 'layout/header.php';

require_once __DIR__ . '/../app/Controller/categoriaController.php';

$controller = new CategoriaController();
$categorias = $controller->getAll();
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
                <h6 class="mb-0 text-uppercase small">Panel organizador</h6>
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

              <!-- ENCABEZADO -->
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="mb-1 text-white">Gestión de Categorías</h3>
                  <p class="mb-0" style="color: #fa9b0b;">
                    Administra las categorías registradas en el sistema USIVENT.
                  </p>
                </div>

                <span class="badge rounded-pill"
                      style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
                  <i class="bi bi-folder-gear me-1"></i>organizador
                </span>
              </div>

              <!-- BOTONES + BUSCADOR -->
              <div class="mb-4 p-3 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <div class="row g-3 justify-content-between align-items-center">

                  <!-- Botones -->
                  <div class="col-auto d-flex gap-2">
                    <a href="categoria_nueva.php"
                      class="btn text-dark"
                      style="background-color:#fa9b0b; border-color:#fa9b0b;">
                      <i class="bi bi-plus-lg me-1"></i> Nueva categoría
                    </a>
                  </div>

                  <!-- Buscador -->
                  <div class="col-auto">
                    <form class="input-group input-group-sm">
                      <input type="text" class="form-control"
                             placeholder="Buscar categoría...">
                      <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                      </button>
                    </form>
                  </div>

                </div>

              </div>

              <!-- TABLA -->
              <div class="p-3 rounded-4"
                   style="background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.05);">

                <div class="table-responsive">
                  <table class="table table-dark table-hover align-middle mb-0"
                         style="background: rgba(10,10,10,0.9);">
                    <thead style="background: rgba(255,255,255,0.03);">
                      <tr>
                        <th style="width:40px;"><input type="checkbox" class="form-check-input"></th>
                        <th style="width:140px;">Acciones</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                      </tr>
                    </thead>

                    <tbody>
                      <?php if (!empty($categorias)): ?>
                        <?php foreach ($categorias as $cat): ?>
                          <tr>
                            <td><input type="checkbox" class="form-check-input" value="<?= $cat['id'] ?>"></td>

                            <td>
                              <div class="btn-group btn-group-sm">
                                <a href="categoria_ver.php?id=<?= $cat['id'] ?>" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                                <a href="categoria_editar.php?id=<?= $cat['id'] ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <a href="categoria_eliminar.php?id=<?= $cat['id'] ?>" class="btn btn-outline-danger"
                                   onclick="return confirm('¿Eliminar categoría?');"><i class="bi bi-trash"></i></a>
                              </div>
                            </td>

                            <td><?= $cat['id'] ?></td>
                            <td><?= htmlspecialchars($cat['nombre']) ?></td>
                            <td><?= htmlspecialchars($cat['descripcion']) ?></td>

                            <td>
                              <?php if ((int)$cat['estado'] === 1): ?>
                                <span class="badge bg-success">Activa</span>
                              <?php else: ?>
                                <span class="badge bg-secondary">Inactiva</span>
                              <?php endif; ?>
                            </td>

                          </tr>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="6" class="text-center">No hay categorías registradas.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>

                  </table>
                </div>

                <!-- FOOT TABLE -->
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-secondary">
                  <button class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Eliminar seleccionados
                  </button>

                  <nav>
                    <ul class="pagination pagination-sm mb-0 pagination-usivent">
                      <li class="page-item disabled"><span class="page-link">Anterior</span></li>
                      <li class="page-item active"><span class="page-link">1</span></li>
                      <li class="page-item"><a href="#" class="page-link">2</a></li>
                      <li class="page-item"><a href="#" class="page-link">3</a></li>
                      <li class="page-item"><a href="#" class="page-link">Siguiente</a></li>
                    </ul>
                  </nav>
                </div>

              </div>

            </div>
          </div>

        </div><!-- col contenido -->

      </div><!-- row -->
    </div><!-- container-fluid -->

  </section>

</main>

<style>
  .table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.03) !important;
  }

  /* Paginación estilo USIVENT */
.pagination-usivent .page-link {
  background-color: rgba(10, 10, 10, 0.95);
  border-color: rgba(250, 155, 11, 0.35);
  color: #f8f9fa;
  font-size: 0.8rem;
}

.pagination-usivent .page-link:hover {
  background-color: #fa9b0b;
  border-color: #fa9b0b;
  color: #000;
}

/* Página activa */
.pagination-usivent .page-item.active .page-link {
  background-color: #fa9b0b;
  border-color: #fa9b0b;
  color: #000;
}

/* Deshabilitado (Anterior cuando está al inicio, etc.) */
.pagination-usivent .page-item.disabled .page-link {
  background-color: rgba(255, 255, 255, 0.03);
  border-color: rgba(255, 255, 255, 0.08);
  color: rgba(255, 255, 255, 0.35);
}
</style>

<?php include 'layout/footer.php'; ?>
