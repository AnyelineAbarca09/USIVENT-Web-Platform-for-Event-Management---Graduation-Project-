<?php
session_start();
include 'layout/header.php';
?>

<main class="main">

  <section class="section"
    style="
      padding-top: 130px;
      padding-bottom: 80px;
      min-height: 100vh;
      background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #fa9b0b);
    ">

    <div class="container">

      <!-- ENCABEZADO -->
      <div class="row justify-content-center mb-5">
        <div class="col-lg-10 text-center">

          <span class="badge rounded-pill mb-3"
                style="background: rgba(212,91,0,0.18); border: 1px solid #fa9b0b; color:#ffc107;">
            <i class="bi bi-question-circle me-1"></i> Preguntas frecuentes
          </span>

          <h1 class="display-5 fw-bold text-white mb-3">
            Preguntas <span style="color:#fa9b0b;">Frecuentes</span>
          </h1>

          <p class="lead"
             style="color: rgba(255,255,255,0.8); max-width: 750px; margin: 0 auto;">
            Encuentra respuestas a las dudas más comunes sobre el uso de la plataforma USIVENT.
          </p>

        </div>
      </div>

      <!-- CARD PRINCIPAL FAQ -->
      <div class="row justify-content-center">
        <div class="col-lg-9">

          <div class="card border-0 shadow-lg rounded-4 mb-4"
               style="background: rgba(15, 10, 10, 0.96); color:#fff;">
            <div class="card-body p-4 p-md-5">

              <h3 class="text-white mb-4">
                <i class="bi bi-info-circle me-2" style="color:#fa9b0b;"></i>
                Centro de ayuda
              </h3>

              <!-- ACORDEÓN -->
              <div class="accordion" id="faqAccordion" style="--bs-accordion-bg: #111; --bs-accordion-color: #fff;">

                <!-- PREGUNTA 1 -->
                <div class="accordion-item"
                     style="background: rgba(0,0,0,0.7); border:1px solid rgba(255,255,255,0.1);">
                  <h2 class="accordion-header" id="faq1">
                    <button class="accordion-button collapsed"
                            style="background: rgba(0,0,0,0.6); color:#fa9b0b;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                      ¿Qué es USIVENT?
                    </button>
                  </h2>

                  <div id="collapse1" class="accordion-collapse collapse"
                       data-bs-parent="#faqAccordion">
                    <div class="accordion-body" style="color: rgba(255,255,255,0.85);">
                      USIVENT es una plataforma diseñada para gestionar eventos
                      académicos y profesionales, permitiendo su creación,
                      organización, publicación y administración en un solo lugar.
                    </div>
                  </div>
                </div>

                <!-- PREGUNTA 2 -->
                <div class="accordion-item"
                     style="background: rgba(0,0,0,0.7); border:1px solid rgba(255,255,255,0.1);">
                  <h2 class="accordion-header" id="faq2">
                    <button class="accordion-button collapsed"
                            style="background: rgba(0,0,0,0.6); color:#fa9b0b;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                      ¿Cómo puedo registrarme a un evento?
                    </button>
                  </h2>

                  <div id="collapse2" class="accordion-collapse collapse"
                       data-bs-parent="#faqAccordion">
                    <div class="accordion-body" style="color: rgba(255,255,255,0.85);">
                      Dentro de cada evento encontrarás un botón de inscripción.
                      Al hacer clic podrás completar tus datos y confirmar tu participación.
                    </div>
                  </div>
                </div>

                <!-- PREGUNTA 3 -->
                <div class="accordion-item"
                     style="background: rgba(0,0,0,0.7); border:1px solid rgba(255,255,255,0.1);">
                  <h2 class="accordion-header" id="faq3">
                    <button class="accordion-button collapsed"
                            style="background: rgba(0,0,0,0.6); color:#fa9b0b;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                      ¿Los eventos pueden ser virtuales?
                    </button>
                  </h2>

                  <div id="collapse3" class="accordion-collapse collapse"
                       data-bs-parent="#faqAccordion">
                    <div class="accordion-body" style="color: rgba(255,255,255,0.85);">
                      Sí. La plataforma permite crear eventos tanto presenciales
                      como virtuales, añadiendo enlaces de transmisión o plataformas externas.
                    </div>
                  </div>
                </div>

                <!-- PREGUNTA 4 -->
                <div class="accordion-item"
                     style="background: rgba(0,0,0,0.7); border:1px solid rgba(255,255,255,0.1);">
                  <h2 class="accordion-header" id="faq4">
                    <button class="accordion-button collapsed"
                            style="background: rgba(0,0,0,0.6); color:#fa9b0b;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                      ¿Puedo obtener un certificado de participación?
                    </button>
                  </h2>

                  <div id="collapse4" class="accordion-collapse collapse"
                       data-bs-parent="#faqAccordion">
                    <div class="accordion-body" style="color: rgba(255,255,255,0.85);">
                      Dependiendo del evento, es posible que se generen certificados.
                      Esta opción queda a criterio del administrador del evento.
                    </div>
                  </div>
                </div>

                <!-- PREGUNTA 5 -->
                <div class="accordion-item"
                     style="background: rgba(0,0,0,0.7); border:1px solid rgba(255,255,255,0.1);">
                  <h2 class="accordion-header" id="faq5">
                    <button class="accordion-button collapsed"
                            style="background: rgba(0,0,0,0.6); color:#fa9b0b;"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                      ¿Cómo contacto al soporte de USIVENT?
                    </button>
                  </h2>

                  <div id="collapse5" class="accordion-collapse collapse"
                       data-bs-parent="#faqAccordion">
                    <div class="accordion-body" style="color: rgba(255,255,255,0.85);">
                      Puedes comunicarte con el equipo mediante la sección de contacto
                      o a través del correo institucional asociado a la plataforma.
                    </div>
                  </div>
                </div>

              </div><!-- /ACORDEÓN -->
            </div>
          </div>

          <!-- MENSAJE FINAL -->
          <div class="text-center mt-4">
            <p style="color: rgba(255,255,255,0.75);">
              ¿No encontraste la respuesta que buscabas?
            </p>
            <a href="contacto.php"
               class="btn fw-semibold"
               style="
                 background-color:#fa9b0b;
                 border-color:#fa9b0b;
                 color:#fff !important;
                 padding: 0.6rem 1.4rem;
                 border-radius: 8px;
               ">
              <i class="bi bi-envelope-paper me-1"></i> Contactar soporte
            </a>
          </div>

        </div>
      </div>

    </div><!-- /container -->

  </section>
</main>

<?php include 'layout/footer.php'; ?>
