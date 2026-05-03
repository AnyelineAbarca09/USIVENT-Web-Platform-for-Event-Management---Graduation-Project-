<?php
session_start();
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

    <div class="container">

      <!-- ENCABEZADO PRINCIPAL -->
      <div class="row justify-content-center mb-4">
        <div class="col-lg-10 text-center">

          <span class="badge rounded-pill mb-3"
                style="background: rgba(212, 91, 0, 0.15); border: 1px solid #fa9b0b; color:#ffc107;">
            <i class="bi bi-chat-dots me-1"></i> Contacto
          </span>

          <h1 class="text-white mb-2">
            Ponte en contacto con <span style="color:#fa9b0b;">USIVENT</span>
          </h1>

          <p class="mb-0" style="color: rgba(255,255,255,0.75);">
            ¿Tienes dudas sobre un evento, problemas con la plataforma o deseas proponer una colaboración?
            Completa el formulario y nuestro equipo se pondrá en contacto contigo lo antes posible.
          </p>
        </div>
      </div>

      <!-- ALERTAS (por si luego usas $_SESSION['success'] o $_SESSION['error']) -->
      <div class="row justify-content-center mb-3">
        <div class="col-lg-8">
          <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
              <?= htmlspecialchars($_SESSION['success']); ?>
            </div>
            <?php unset($_SESSION['success']); ?>
          <?php endif; ?>

          <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger">
              <?= htmlspecialchars($_SESSION['error']); ?>
            </div>
            <?php unset($_SESSION['error']); ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="row g-4">

        <!-- COLUMNA IZQUIERDA: INFO DE CONTACTO -->
        <div class="col-lg-4">

          <div class="card border-0 shadow-lg rounded-4 mb-4"
               style="background: rgba(15, 10, 10, 0.96); color: #fff;">
            <div class="card-body p-4">

              <h5 class="mb-3 text-white">
                <i class="bi bi-info-circle me-2" style="color:#fa9b0b;"></i>
                Información de contacto
              </h5>

              <p class="mb-4" style="color: rgba(255,255,255,0.8);">
                Nuestro equipo está disponible para ayudarte con cualquier consulta sobre la plataforma,
                eventos, inscripciones o soporte técnico.
              </p>

              <div class="d-flex align-items-start mb-3">
                <div class="me-3">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                        style="width:40px; height:40px; background:rgba(250,155,11,0.15); color:#fa9b0b;">
                    <i class="bi bi-envelope-open"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-1 text-white">Correo electrónico</h6>
                  <p class="mb-0" style="color: rgba(255,255,255,0.75);">
                    soporte@usivent.com<br>
                    eventos@usivent.com
                  </p>
                </div>
              </div>

              <div class="d-flex align-items-start mb-3">
                <div class="me-3">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                        style="width:40px; height:40px; background:rgba(250,155,11,0.15); color:#fa9b0b;">
                    <i class="bi bi-telephone"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-1 text-white">Teléfono</h6>
                  <p class="mb-0" style="color: rgba(255,255,255,0.75);">
                    +506 2771-6767<br>
                    Lunes a Viernes · 8:00 a.m. - 10:00 p.m.
                  </p>
                </div>
              </div>

              <div class="d-flex align-items-start">
                <div class="me-3">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                        style="width:40px; height:40px; background:rgba(250,155,11,0.15); color:#fa9b0b;">
                    <i class="bi bi-geo-alt"></i>
                  </span>
                </div>
                <div>
                  <h6 class="mb-1 text-white">Ubicación</h6>
                  <p class="mb-0" style="color: rgba(255,255,255,0.75);">
                    San Isidro, Pérez Zeledón, 2 Km al norte del Liceo UNESCO <br>
                   
                  </p>
                </div>
              </div>

            </div>
          </div>

          <!-- CARD REDES SOCIALES / EXTRA -->
          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96); color: #fff;">
            <div class="card-body p-4">

              <h5 class="mb-3 text-white">
                <i class="bi bi-share me-2" style="color:#fa9b0b;"></i>
                Síguenos
              </h5>

              <p class="mb-4" style="color: rgba(255,255,255,0.8);">
                Mantente al día con los eventos, anuncios y noticias de USIVENT.
              </p>

              <div class="d-flex flex-wrap gap-2">
                <a href="#" class="btn btn-sm"
                   style="background:rgba(250,155,11,0.18); border:1px solid #fa9b0b; color:#fa9b0b;">
                  <i class="bi bi-facebook me-1"></i> Facebook
                </a>
                <a href="#" class="btn btn-sm"
                   style="background:rgba(250,155,11,0.18); border:1px solid #fa9b0b; color:#fa9b0b;">
                  <i class="bi bi-instagram me-1"></i> Instagram
                </a>
                <a href="#" class="btn btn-sm"
                   style="background:rgba(250,155,11,0.18); border:1px solid #fa9b0b; color:#fa9b0b;">
                  <i class="bi bi-whatsapp me-1"></i> WhatsApp
                </a>
              </div>

            </div>
          </div>

        </div>

        <!-- COLUMNA DERECHA: FORMULARIO DE CONTACTO -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96); color:#fff;">
            <div class="card-body p-4 p-md-5">

              <h4 class="mb-3 text-white">
                <i class="bi bi-pencil-square me-2" style="color:#fa9b0b;"></i>
                Envíanos tu mensaje
              </h4>

              <p class="mb-4" style="color: rgba(255,255,255,0.8);">
                Completa el siguiente formulario y cuéntanos en qué podemos ayudarte.
              </p>

              <form action="enviar_contacto.php" method="POST" novalidate>

                <div class="row g-3">

                  <div class="col-md-6">
                    <label class="form-label text-white">Nombre completo <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nombre"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="Ej: Juan Pérez"
                           required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-white">Correo electrónico <span class="text-danger">*</span></label>
                    <input type="email"
                           name="email"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="ejemplo@correo.com"
                           required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-white">Asunto <span class="text-danger">*</span></label>
                    <input type="text"
                           name="asunto"
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="Motivo del mensaje"
                           required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-white">Tipo de consulta</label>
                    <select name="tipo_consulta"
                            class="form-control bg-dark text-white border-secondary">
                      <option value="">-- Selecciona una opción --</option>
                      <option value="soporte">Soporte técnico</option>
                      <option value="evento">Consulta sobre un evento</option>
                      <option value="inscripciones">Inscripciones y entradas</option>
                      <option value="sugerencias">Sugerencias / Mejora</option>
                      <option value="otro">Otro</option>
                    </select>
                  </div>

                  <div class="col-12">
                    <label class="form-label text-white">Mensaje <span class="text-danger">*</span></label>
                    <textarea name="mensaje"
                              rows="5"
                              class="form-control bg-dark text-white border-secondary"
                              placeholder="Escribe aquí todos los detalles de tu consulta..."
                              required></textarea>
                  </div>

                  <div class="col-12 d-flex justify-content-between align-items-center mt-3">

                    <small style="color: rgba(255,255,255,0.7);">
                      <i class="bi bi-shield-lock me-1"></i>
                      Tu información será tratada de forma confidencial.
                    </small>

                    <button type="submit"
                            class="btn px-4"
                            style="background-color:#fa9b0b; border-color:#fa9b0b; color:#fff; font-weight:600;">
                      <i class="bi bi-send me-1"></i>
                      Enviar mensaje
                    </button>

                  </div>

                </div>

              </form>

            </div>
          </div>

          <!-- OPCIONAL: MAPA / UBICACIÓN -->
         <div class="card border-0 shadow-lg rounded-4 mt-4"
     style="background: rgba(15, 10, 10, 0.96); color:#fff;">
  <div class="card-body p-3">

    <div class="d-flex justify-content-between align-items-center mb-2">
      <h6 class="mb-0 text-white">
        <i class="bi bi-map me-2" style="color:#fa9b0b;"></i>
        Ubicación UISIL – Sede Pérez Zeledón
      </h6>
      <small style="color: rgba(255,255,255,0.6);">
        Barrio Las Américas, San Isidro de El General.
      </small>
    </div>

    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3930.26912432453!2d-83.7085373250272!3d9.383214990703726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa1692e53decd05%3A0x7f28b756ce032b29!2sUISIL%20-%20Universidad%20Internacional%20San%20Isidro%20Labrador!5e0!3m2!1ses!2scr!4v1733707200000"
        style="border:0;"
        allowfullscreen
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

  </div>
</div>

      </div><!-- row -->

    </div><!-- container -->

  </section>

</main>

<?php include 'layout/footer.php'; ?>
