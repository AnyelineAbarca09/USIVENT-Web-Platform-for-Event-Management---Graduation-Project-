<?php include 'layout/header.php'; ?>

<!-- ====== ESTILOS PARA PLACEHOLDER Y TEXTOS ====== -->
<style>
  /* Color corporativo actualizado */
  .text-usivent {
    color: #fa9b0b !important;
  }

  /* Placeholder blanco */
  ::placeholder {
    color: rgba(255,255,255,0.80) !important;
    opacity: 1;
  }

  /* Textos debajo de inputs */
  .text-muted {
    color: rgba(255,255,255,0.75) !important;
  }

  .bg-gradient-usivent {
    background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #fa9b0b);
    background-size: 300% 300%;
    animation: gradientMoveUsivent 9s ease-in-out infinite;
  }

  /* Movimiento circular */
  @keyframes gradientMoveUsivent {
    0%   { background-position: 0% 0%; }
    25%  { background-position: 100% 0%; }
    50%  { background-position: 100% 100%; }
    75%  { background-position: 0% 100%; }
    100% { background-position: 0% 0%; }
  }


</style>

<main class="main">

  <section class="section bg-gradient-usivent"
          style="
            padding-top: 140px;
            padding-bottom: 80px;
            min-height: 100vh;
    ">

    <div class="container d-flex justify-content-center">

      <div class="col-lg-6 col-md-8">

        <!-- CARD REGISTRO -->
        <div class="card border-0 shadow-lg rounded-4"
             style="background: rgba(20, 15, 15, 0.95); color: #fff;">

          <div class="card-body p-4 p-md-5">

            <!-- TITULO -->
            <div class="text-center mb-4">
              <h2 class="mb-1 text-white">Crear cuenta</h2>
              <p class="mb-0 text-usivent">
                Regístrate para gestionar tus eventos
              </p>
            </div>

            <form action="register_action.php" method="POST" enctype="multipart/form-data" autocomplete="off">

              <!-- FOTO DE PERFIL -->
              <div class="mb-3">
                <label for="foto_perfil" class="form-label text-usivent">Foto de perfil</label>
                <input
                  type="file"
                  class="form-control rounded-3"
                  style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                  id="foto_perfil"
                  name="foto_perfil"
                  accept="image/*"
                >
                <small class="text-muted">Formatos permitidos: JPG, PNG — Máx: 2MB</small>
              </div>

              <!-- NOMBRE -->
              <div class="mb-3">
                <label for="nombre" class="form-label text-usivent">Nombre completo</label>
                <input
                  type="text"
                  class="form-control rounded-3"
                  style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                  id="nombre"
                  name="nombre"
                  placeholder="Nombre y apellidos"
                  required
                >
              </div>

              <!-- CEDULA -->
              <div class="mb-3">
                <label for="idUsuario" class="form-label text-usivent">ID / Cédula institucional</label>
                <input
                  type="text"
                  class="form-control rounded-3"
                  style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                  id="idUsuario"
                  name="idUsuario"
                  placeholder="Ej: 2023123456"
                >
                <small class="text-muted">Si aplica, utiliza tu número institucional.</small>
              </div>

              <!-- EMAIL -->
              <div class="mb-3">
                <label for="email" class="form-label text-usivent">Correo institucional</label>
                <input
                  type="email"
                  class="form-control rounded-3"
                  style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                  id="email"
                  name="email"
                  placeholder="usuario@estudiante.cr"
                  required
                >
              </div>

              <!-- CONTRASEÑA -->
              <div class="mb-3">
                <label for="password" class="form-label text-usivent">Contraseña</label>
                <div class="input-group position-relative">
                  <input
                    type="password"
                    class="form-control rounded-3"
                    style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                    id="password"
                    name="password"
                    placeholder="Escribe tu contraseña"
                    required
                  >
                  <span class="toggle-password position-absolute"
                        data-target="password"
                        style="right: 12px; top: 50%; transform: translateY(-50%); cursor:pointer;">
                      <i class="bi bi-eye-slash text-usivent"></i>
                  </span>
                </div>
              </div>

              <!-- CONFIRMAR CONTRASEÑA -->
              <div class="mb-3">
                <label for="password_confirm" class="form-label text-usivent">Confirmar contraseña</label>
                <div class="input-group position-relative">
                  <input
                    type="password"
                    class="form-control rounded-3"
                    style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                    id="password_confirm"
                    name="password_confirm"
                    placeholder="Repite tu contraseña"
                    required
                  >
                  <span class="toggle-password position-absolute"
                        data-target="password_confirm"
                        style="right: 12px; top: 50%; transform: translateY(-50%); cursor:pointer;">
                      <i class="bi bi-eye-slash text-usivent"></i>
                  </span>
                </div>
              </div>

              <!-- BOTON -->
              <button type="submit"
                      class="btn w-100 mb-3 rounded-3"
                      style="background:#fa9b0b; color:#000; font-weight:600;">
                <i class="bi bi-person-plus me-1"></i> Registrarse
              </button>

              <!-- LOGIN -->
              <div class="text-center small">
                ¿Ya tienes una cuenta?
                <a href="login.php" class="text-decoration-none text-usivent">Inicia sesión</a>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>

  </section>

</main>

<script>
document.querySelectorAll('.toggle-password').forEach(icon => {
  icon.addEventListener('click', () => {
    const target = document.getElementById(icon.getAttribute('data-target'));
    const eye = icon.querySelector('i');

    if (target.type === 'password') {
      target.type = 'text';
      eye.classList.remove('bi-eye-slash');
      eye.classList.add('bi-eye');
    } else {
      target.type = 'password';
      eye.classList.remove('bi-eye');
      eye.classList.add('bi-eye-slash');
    }
  });
});
</script>

<?php include 'layout/footer.php'; ?>
