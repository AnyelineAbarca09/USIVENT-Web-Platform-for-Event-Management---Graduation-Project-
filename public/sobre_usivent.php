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

      <!-- HERO / ENCABEZADO -->
      <div class="row justify-content-center mb-5">
        <div class="col-lg-10 text-center">

          <span class="badge rounded-pill mb-3"
                style="background: rgba(212,91,0,0.18); border: 1px solid #fa9b0b; color:#ffc107;">
            <i class="bi bi-stars me-1"></i> Plataforma de gestión de eventos
          </span>

          <h1 class="display-5 fw-bold text-white mb-3">
            Sobre <span style="color:#fa9b0b;">USIVENT</span>
          </h1>

          <p class="lead"
             style="color: rgba(255,255,255,0.82); max-width: 750px; margin: 0 auto;">
            USIVENT es una plataforma pensada para centralizar la organización de
            eventos académicos, conferencias, talleres y actividades especiales,
            ofreciendo una experiencia moderna tanto para administradores como para participantes.
          </p>
        </div>
      </div>

      <!-- SECCIÓN: QUÉ ES USIVENT -->
      <div class="row justify-content-center mb-5">
        <div class="col-lg-10">

          <div class="card border-0 shadow-lg rounded-4"
               style="background: rgba(15, 10, 10, 0.96); color: #fff;">
            <div class="card-body p-4 p-md-5">

              <div class="row g-4 align-items-center">

                <div class="col-lg-6">
                  <h2 class="h3 text-white mb-3">
                    ¿Qué es USIVENT?
                  </h2>
                  <p style="color: rgba(255,255,255,0.8);">
                    USIVENT nace como una solución integral para gestionar el ciclo completo de un
                    evento: desde su creación, publicación y difusión, hasta el registro de
                    participantes y el seguimiento posterior.
                  </p>
                  <p style="color: rgba(255,255,255,0.8);">
                    La plataforma permite a los administradores configurar eventos con
                    <strong>categorías, expositores, modalidades, horarios, lugares</strong>
                    y contenido enriquecido, manteniendo siempre una interfaz clara, elegante
                    y adaptada a las necesidades de la institución.
                  </p>
                </div>

                <div class="col-lg-6">
                  <div class="p-4 rounded-4 h-100"
                       style="background: radial-gradient(circle at top, rgba(250,155,11,0.25), rgba(0,0,0,0.9)); border: 1px solid rgba(250,155,11,0.35);">
                    <h3 class="h5 text-white mb-3">
                      Objetivo principal
                    </h3>
                    <p class="mb-3" style="color: rgba(255,255,255,0.8);">
                      Brindar una herramienta centralizada para:
                    </p>
                    <ul class="mb-0"
                        style="color: rgba(255,255,255,0.85); padding-left: 1.1rem;">
                      <li class="mb-2">
                        Facilitar la <strong>gestión de eventos</strong> y la comunicación con los asistentes.
                      </li>
                      <li class="mb-2">
                        Mejorar la <strong>experiencia visual</strong> y la usabilidad tanto en escritorio como en dispositivos móviles.
                      </li>
                      <li class="mb-2">
                        Unificar la información clave de actividades, expositores y horarios en un solo lugar.
                      </li>
                    </ul>
                  </div>
                </div>

              </div>

            </div>
          </div>

        </div>
      </div>

      <!-- SECCIÓN: CARACTERÍSTICAS PRINCIPALES -->
      <div class="row mb-5">
        <div class="col-12 text-center mb-4">
          <h2 class="h3 text-white mb-2">Características principales</h2>
          <p style="color: rgba(255,255,255,0.75); max-width: 650px; margin: 0 auto;">
            USIVENT integra un conjunto de módulos diseñados para simplificar la
            organización de eventos y ofrecer una experiencia intuitiva.
          </p>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 border-0 rounded-4"
               style="background: rgba(0,0,0,0.75); border: 1px solid rgba(255,255,255,0.06);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="me-3 d-flex align-items-center justify-content-center"
                     style="width:44px; height:44px; border-radius: 12px;
                            background: rgba(250,155,11,0.15); border:1px solid rgba(250,155,11,0.7);">
                  <i class="bi bi-calendar-event" style="color:#fa9b0b; font-size:1.3rem;"></i>
                </div>
                <h3 class="h5 mb-0 text-white">Gestión de eventos</h3>
              </div>
              <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                Creación, edición y administración de eventos con título, descripción,
                fechas, modalidad, lugar, imagen de portada y más, todo desde un panel
                administrativo moderno.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 border-0 rounded-4"
               style="background: rgba(0,0,0,0.75); border: 1px solid rgba(255,255,255,0.06);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="me-3 d-flex align-items-center justify-content-center"
                     style="width:44px; height:44px; border-radius: 12px;
                            background: rgba(250,155,11,0.15); border:1px solid rgba(250,155,11,0.7);">
                  <i class="bi bi-person-badge" style="color:#fa9b0b; font-size:1.3rem;"></i>
                </div>
                <h3 class="h5 mb-0 text-white">Módulo de expositores</h3>
              </div>
              <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                Registro y administración de expositores, incluyendo nombre,
                especialidad, tema y estado. Cada evento puede asociar uno o varios
                expositores activos de forma sencilla.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 border-0 rounded-4"
               style="background: rgba(0,0,0,0.75); border: 1px solid rgba(255,255,255,0.06);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="me-3 d-flex align-items-center justify-content-center"
                     style="width:44px; height:44px; border-radius: 12px;
                            background: rgba(250,155,11,0.15); border:1px solid rgba(250,155,11,0.7);">
                  <i class="bi bi-tags" style="color:#fa9b0b; font-size:1.3rem;"></i>
                </div>
                <h3 class="h5 mb-0 text-white">Categorías y organización</h3>
              </div>
              <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                Los eventos se agrupan por categorías, lo que facilita la búsqueda,
                filtrado y visualización de actividades relacionadas según el tipo
                de evento o área de interés.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 border-0 rounded-4"
               style="background: rgba(0,0,0,0.75); border: 1px solid rgba(255,255,255,0.06);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="me-3 d-flex align-items-center justify-content-center"
                     style="width:44px; height:44px; border-radius: 12px;
                            background: rgba(250,155,11,0.15); border:1px solid rgba(250,155,11,0.7);">
                  <i class="bi bi-laptop" style="color:#fa9b0b; font-size:1.3rem;"></i>
                </div>
                <h3 class="h5 mb-0 text-white">Diseño responsivo</h3>
              </div>
              <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                Toda la interfaz está construida sobre Bootstrap, con un diseño
                oscuro y acentos naranjas que se adaptan correctamente a diferentes
                tamaños de pantalla, ideal para escritorio y móviles.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 border-0 rounded-4"
               style="background: rgba(0,0,0,0.75); border: 1px solid rgba(255,255,255,0.06);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="me-3 d-flex align-items-center justify-content-center"
                     style="width:44px; height:44px; border-radius: 12px;
                            background: rgba(250,155,11,0.15); border:1px solid rgba(250,155,11,0.7);">
                  <i class="bi bi-shield-lock" style="color:#fa9b0b; font-size:1.3rem;"></i>
                </div>
                <h3 class="h5 mb-0 text-white">Control de acceso</h3>
              </div>
              <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                El acceso a los paneles de administración se gestiona mediante
                autenticación y roles, permitiendo que solo los usuarios autorizados
                puedan crear, editar o desactivar eventos.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 border-0 rounded-4"
               style="background: rgba(0,0,0,0.75); border: 1px solid rgba(255,255,255,0.06);">
            <div class="card-body p-4">
              <div class="d-flex align-items-center mb-3">
                <div class="me-3 d-flex align-items-center justify-content-center"
                     style="width:44px; height:44px; border-radius: 12px;
                            background: rgba(250,155,11,0.15); border:1px solid rgba(250,155,11,0.7);">
                  <i class="bi bi-qr-code" style="color:#fa9b0b; font-size:1.3rem;"></i>
                </div>
                <h3 class="h5 mb-0 text-white">Integraciones futuras</h3>
              </div>
              <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                La arquitectura del sistema permite incorporar funciones como códigos
                QR para acceso a eventos, registro de asistencia, reportes y más
                características avanzadas en versiones posteriores.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- SECCIÓN: VISIÓN / MENSAJE FINAL -->
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="card border-0 rounded-4 shadow-lg"
               style="background: rgba(10, 8, 8, 0.96); color:#fff;">
            <div class="card-body p-4 p-md-5">

              <div class="row align-items-center g-4">
                <div class="col-md-8">
                  <h2 class="h4 text-white mb-3">
                    Visión de la plataforma
                  </h2>
                  <p class="mb-3" style="color: rgba(255,255,255,0.8);">
                    USIVENT busca convertirse en el punto de referencia para la
                    gestión de actividades y eventos dentro de la institución,
                    permitiendo que la comunidad tenga una vista clara, ordenada y
                    siempre actualizada de todo lo que sucede.
                  </p>
                  <p class="mb-0" style="color: rgba(255,255,255,0.8);">
                    La meta es seguir evolucionando el proyecto, integrando nuevas
                    funcionalidades, mejorando la experiencia visual y facilitando
                    aún más el trabajo de quienes organizan y participan en los eventos.
                  </p>
                </div>
                <div class="col-md-4 text-md-end text-center">
                  <a href="index.php"
                     class="btn fw-semibold"
                     style="
                       background-color:#fa9b0b;
                       border-color:#fa9b0b;
                       color:#fff !important;
                       padding: 0.75rem 1.8rem;
                       border-radius: 999px;
                     ">
                    <i class="bi bi-calendar-week me-1" style="color:#fff;"></i>
                    Ver eventos
                  </a>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div><!-- /container -->

  </section>

</main>

<?php include 'layout/footer.php'; ?>
