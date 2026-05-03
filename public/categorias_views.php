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
      background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #fa9b0b);
    ">

    <div class="container-fluid">
      <div class="row g-4">

        <!-- SIDEBAR -->
        <div class="col-lg-3 col-md-4">
          <div class="card border-0 shadow-lg rounded-4"
              style="background: rgba(15, 10, 10, 0.96);">
            <div class="card-body p-3">

              <?php
                $active = 'categorias';
                include 'layout/sidebar_admin.php';
              ?>

            </div>
          </div>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="col-lg-9 col-md-8">

          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96);">
            <div class="card-body p-4">

              <!-- TITULO -->
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="mb-1 text-white">Gestión de categorías</h3>
                  <p class="mb-0" style="color: #fa9b0b;">
                    Administra las categorías de eventos.
                  </p>
                </div>

                <span class="badge rounded-pill"
                      style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
                  <i class="bi bi-list-ul me-1"></i>Administrador
                </span>
              </div>

              <!-- ALERTAS -->
              <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; ?></div>
                <?php unset($_SESSION['success']); ?>
              <?php endif; ?>

              <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error']; ?></div>
                <?php unset($_SESSION['error']); ?>
              <?php endif; ?>

              <!-- PANEL SUPERIOR -->
              <div class="mb-4 p-3 rounded-4"
                   style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">

                <div class="row g-3 justify-content-between align-items-center">

                  <!-- Botón nueva categoría -->
                 <div class="col-auto d-flex gap-2">
                  <a href="categoria_nueva.php" 
                    class="btn fw-semibold"
                    style="
                      background-color:#fa9b0b;
                      border-color:#fa9b0b;
                      color:#fff !important;
                    ">
                    <i class="bi bi-plus-lg me-1" style="color:#fff !important;"></i>
                    Nueva categoría
                  </a>
                </div>


                  <!-- BUSCADOR -->
                  <div class="col-auto">
                <form class="input-group input-group-sm" method="GET">
                  
                  <input type="text"
                        class="form-control bg-dark text-white border-secondary"
                        placeholder="Buscar expositor..."
                        name="buscar"
                        value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>">

                  <button class="btn"
                          type="submit"
                          style="
                            border: 1px solid #fa9b0b;
                            background: transparent;
                            color: #ffffff;
                          ">
                    <i class="bi bi-search" style="color:#ffffff;"></i>
                  </button>

                </form>
              </div>

                </div>
              </div>

              <!-- TABLA -->
              <div class="p-3 rounded-4"
                   style="background: rgba(255,255,255,0.015); border: 1px solid rgba(255,255,255,0.05);">

                <!-- FORM para eliminar seleccionados -->
                <form id="formEliminarSeleccionados" action="categorias_eliminar_seleccionados.php" method="POST">

                  <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0"
                           style="background: rgba(10,10,10,0.9);">

                      <thead style="background: rgba(255,255,255,0.03);">
                        <tr>
                          <th width="40"><input type="checkbox" class="form-check-input" id="checkAll"></th>
                          <th width="140">Acciones</th>
                          <th>ID</th>
                          <th>Nombre</th>
                          <th>Descripción</th>
                        </tr>
                      </thead>

                      <tbody>
                        <?php
                        // LÓGICA PHP
                        $busqueda = $_GET['buscar'] ?? '';

                        require_once __DIR__ . '/../app/Models/categoriaModel.php';
                        $categoriaModel = new Categoria();
                        $categorias = $categoriaModel->obtenerTodos();

                        // ACTIVAS
                        $categorias = array_filter($categorias, fn($c) => intval($c['estado']) === 1);

                        // FILTRAR
                        if (!empty($busqueda)) {
                          $texto = mb_strtolower($busqueda);
                          $categorias = array_filter($categorias, function ($cat) use ($texto) {
                            return mb_strpos(mb_strtolower($cat['nombre']), $texto) !== false ||
                                   mb_strpos(mb_strtolower($cat['descripcion']), $texto) !== false;
                          });
                        }

                        if (!empty($categorias)):
                          foreach ($categorias as $cat):
                        ?>

                        <tr>
                          <td>
                            <input type="checkbox" class="form-check-input" name="ids[]" value="<?= $cat['id'] ?>">
                          </td>

                          <td>

                            <div class="btn-group btn-group-sm">

                              <!-- VER -->
                              <a href="categoria_ver.php?id=<?= $cat['id'] ?>"
                                 class="btn"
                                 style="
                                   border:1px solid #00c8ff;
                                   color:#00c8ff;
                                   background:rgba(0,200,255,0.08);
                                 ">
                                <i class="bi bi-eye"></i>
                              </a>

                              <!-- EDITAR -->
                              <a href="categoria_editar.php?id=<?= $cat['id'] ?>"
                                 class="btn"
                                 style="
                                   border:1px solid #fa9b0b;
                                   color:#fa9b0b;
                                   background:rgba(250,155,11,0.08);
                                 ">
                                <i class="bi bi-pencil"></i>
                              </a>

                              <!-- ELIMINAR -->
                              <a href="categoria_eliminar.php?id=<?= $cat['id'] ?>"
                                 class="btn"
                                 style="
                                   border:1px solid #ff4040;
                                   color:#ff4040;
                                   background:rgba(255,64,64,0.08);
                                 "
                                 onclick="return confirm('¿Desactivar esta categoría?');">
                                <i class="bi bi-trash"></i>
                              </a>

                            </div>

                          </td>

                          <td><?= $cat['id'] ?></td>
                          <td><?= htmlspecialchars($cat['nombre']) ?></td>
                          <td><?= htmlspecialchars(mb_substr(strip_tags($cat['descripcion']), 0, 80)) ?></td>
                        </tr>

                        <?php
                          endforeach;
                        else:
                        ?>

                        <tr>
                          <td colspan="5" class="text-center">No hay categorías encontradas.</td>
                        </tr>

                        <?php endif; ?>
                      </tbody>

                    </table>
                  </div>

                  <!-- PIE DE TABLA -->
                  <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-secondary">

                    <button type="button" id="btnEliminarSeleccionados" class="btn btn-danger btn-sm">
                      <i class="bi bi-trash me-1"></i> Eliminar seleccionados
                    </button>

                  </div>

                </form>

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
</style>

<script>
// Seleccionar / deseleccionar todos
document.getElementById('checkAll')?.addEventListener('change', e => {
  document.querySelectorAll('input[name="ids[]"]').forEach(chk => chk.checked = e.target.checked);
});

// Botón eliminar seleccionados
document.getElementById('btnEliminarSeleccionados')?.addEventListener('click', () => {
  const seleccionados = document.querySelectorAll('input[name="ids[]"]:checked');

  if (seleccionados.length === 0) {
    alert('Seleccione al menos una categoría.');
    return;
  }

  if (confirm('¿Deseas desactivar las categorías seleccionadas?')) {
    document.getElementById('formEliminarSeleccionados').submit();
  }
});
</script>

<?php include 'layout/footer.php'; ?>
