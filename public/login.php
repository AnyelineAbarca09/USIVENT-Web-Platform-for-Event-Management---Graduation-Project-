<?php include 'layout/header.php'; ?>
<style>
  /* Fondo degradado animado USIVENT — Movimiento circular & rápido */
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

      <div class="col-lg-5 col-md-7">

        <!-- CARD LOGIN -->
        <div class="card border-0 shadow-lg rounded-4"
             style="background: rgba(20, 15, 15, 0.95); color: #fff;">

          <div class="card-body p-4 p-md-5">

            <!-- TITULO -->
            <div class="text-center mb-4">
              <h2 class="mb-1 text-white">Iniciar sesión</h2>
              <p class="mb-0" style="color:#fa9b0b;">
                Accede al sistema de eventos USIVENT
              </p>
            </div>

            <!-- FORMULARIO -->
            <form action="procesar_login.php" method="POST">

              <div class="mb-3">
                <label for="email" class="form-label" style="color:#fa9b0b;">Correo institucional</label>
                <input type="email" class="form-control rounded-3"
                       style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                       id="email" name="email"
                       placeholder="usuario@estudiante.cr" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label" style="color:#fa9b0b;">Contraseña</label>
                <input type="password" class="form-control rounded-3"
                       style="background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.15); color:white;"
                       id="password" name="password" required>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="remember">
                  <label class="form-check-label text-light" for="remember">
                    Recordarme
                  </label>
                </div>

                <a href="#" class="small text-decoration-none" style="color:#fa9b0b;">
                  ¿Olvidaste tu contraseña?
                </a>
              </div>

              <button type="submit"
                      class="btn w-100 mb-3 rounded-3"
                      style="background:#fa9b0b; color:#000; font-weight:600;">
                <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
              </button>

              <div class="text-center small">
                ¿No tienes cuenta?
                <a href="#" class="text-decoration-none" style="color:#fa9b0b;">Registrarse</a>
              </div>

            </form>

          </div>
        </div>
        <!-- END CARD -->

      </div>
    </div>

  </section>

</main>

<?php include 'layout/footer.php'; ?>
