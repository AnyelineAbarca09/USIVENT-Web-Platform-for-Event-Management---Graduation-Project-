<?php include 'layout/header.php'; ?>

<style>
  #header {
    background: rgba(0,0,0,0.70) !important;
    backdrop-filter: blur(4px);
  }
  .btn-usivent {
    background-color: #fa9b0b !important;
    border-color: #fa9b0b !important;
    color: #000 !important;
    font-weight: 600;
  }

  /* Cambiar números */
  .stat-number {
    color: #fa9b0b !important;
  }

  /* Rayita debajo del número */
  .stat-item::after {
    background: #fa9b0b !important;
  }

  /* Badge flotante */
  .floating-badge {
    background: #fa9b0b !important;
    color: #fff !important;
  }

  .floating-badge i {
    color: #fff !important;
  }

  /* Iconos de tarjetas */
  .highlight-card i {
    color: #fa9b0b !important;
  }

  .highlight-card i,
  .highlight-card i::before {
      color: #fa9b0b !important;
  }

   /* Fondo degradado animado para la sección destacados */
  .bg-gradient-usivent {
     background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #fa9b0b);
     background-size: 300% 300%;
     animation: gradientMoveUsivent 8s ease-in-out infinite;
     color: #fff;
  }

  @keyframes gradientMoveUsivent {
    0%   { background-position: 0% 0%; }
    25%  { background-position: 100% 0%; }
    50%  { background-position: 100% 100%; }
    75%  { background-position: 0% 100%; }
    100% { background-position: 0% 0%; }
  }

</style>

<main class="main">

  <!-- Hero institucional adaptado a una universidad -->
<section id="hero-estudiante" class="hero section dark-background">

  <div class="background-overlay"></div>

  <div class="hero-content">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-lg-10">

          <div class="hero-text">

            <h1 class="hero-title">
              Descubre los eventos académicos<br>que impulsa tu carrera
            </h1>

            <p class="hero-subtitle">
              Participa en actividades formativas, talleres, seminarios, charlas, ferias y proyectos que 
              fortalecen tu crecimiento académico en todas las áreas: educación, administración, ingeniería, 
              ciencias sociales, programas de posgrado y  más.
            </p>

            <div class="event-details d-flex justify-content-center gap-3 flex-wrap mt-4">

              <!-- Tarjeta 1 -->
              <div style="
                  background: rgba(0,0,0,0.55);
                  border: 1px solid rgba(250,155,11,0.6);
                  border-radius: 12px;
                  padding: 14px 18px;
                  min-width: 230px;
                  text-align: center;">
                <i class="bi bi-calendar-event" style="color:#fa9b0b; font-size:1.3rem;"></i>
                <p class="mb-0 mt-1" style="color:#fff; font-size:0.95rem;">
                  Agenda activa durante todo el año
                </p>
              </div>

              <!-- Tarjeta 2 -->
              <div style="
                  background: rgba(0,0,0,0.55);
                  border: 1px solid rgba(250,155,11,0.6);
                  border-radius: 12px;
                  padding: 14px 18px;
                  min-width: 230px;
                  text-align: center;">
                <i class="bi bi-mortarboard" style="color:#fa9b0b; font-size:1.3rem;"></i>
                <p class="mb-0 mt-1" style="color:#fff; font-size:0.95rem;">
                  Eventos abiertos a todas las carreras
                </p>
              </div>

              <!-- Tarjeta 3 -->
              <div style="
                  background: rgba(0,0,0,0.55);
                  border: 1px solid rgba(250,155,11,0.6);
                  border-radius: 12px;
                  padding: 14px 18px;
                  min-width: 230px;
                  text-align: center;">
                <i class="bi bi-people-fill" style="color:#fa9b0b; font-size:1.3rem;"></i>
                <p class="mb-0 mt-1" style="color:#fff; font-size:0.95rem;">
                  Actividades académicas, culturales y profesionales
                </p>
              </div>

            </div>


            </div>
          </div>

          <div class="cta-section">
            <div class="cta-buttons">
               <a href="#eventos-estudiante" 
                  class="btn btn-cta"
                  style="background:#fa9b0b; border-color:#fa9b0b; color:#fff; font-weight:600;">
                  Ver próximos eventos
              </a>
              <a href="#destacados" 
                  class="btn btn-cta"
                  style="background:#fa9b0b; border-color:#fa9b0b; color:#fff; font-weight:600;">
                  Áreas destacadas
              </a>
            </div>
          </div>

        </div><!-- End col-lg-10 -->
      </div><!-- End row -->
    </div><!-- End container -->
  </div><!-- hero-content -->

</section><!-- /Hero Section -->



 <!-- Sección intro corta (versión universitaria) -->
<section id="destacados" class="intro section bg-gradient-usivent">
  <div class="container">

    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="content">

          <h2 style="color:#ffffff;">Fortalece tu formación académica</h2>

          <p class="lead" style="color:#f5f5f5;">
            USIVENT te permite descubrir actividades que complementan tu proceso educativo en diversas áreas.
          </p>

          <p style="color:#f5f5f5;">
            Participa en talleres, seminarios, charlas, proyectos, exposiciones y actividades institucionales
            que impulsan tu perfil profesional, fortalecen tu aprendizaje práctico y fomentan la interacción
            con docentes, expertos y estudiantes de diferentes disciplinas.
          </p>

          <div class="stats-grid">
            <div class="stat-item">
              <div class="stat-number">10+</div>
              <div class="stat-label" style="color:#ffffff;">EVENTOS ACTIVOS</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">8</div>
              <div class="stat-label" style="color:#ffffff;">ÁREAS ACADÉMICAS</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">300+</div>
              <div class="stat-label" style="color:#ffffff;">ESTUDIANTES PARTICIPANDO</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">6</div>
              <div class="stat-label" style="color:#ffffff;">UNIDADES ACADÉMICAS</div>
            </div>
          </div>

        </div>
      </div>

      <div class="col-lg-6">
        <div class="visual-section">
          
          <div class="image-wrapper">
            <img src="assets/img/events/reunion.webp" alt="Actividades académicas" class="img-fluid">
            <div class="gradient-overlay"></div>
            <div class="floating-badge">
              <i class="bi bi-book-half"></i>
              <span>Educación • Administración • Ingeniería</span>
            </div>
          </div>

          <div class="highlight-cards">

            <div class="highlight-card">
              <i class="bi bi-people-fill" style="color:#fa9b0b; font-size:2.4rem;"></i>
              <h4>Comunidades estudiantiles</h4>
              <p>Forma parte de grupos, clubes, círculos de estudio y redes de colaboración interdisciplinaria.</p>
            </div>

            <div class="highlight-card">
              <i class="bi bi-lightbulb-fill" style="color:#fa9b0b; font-size:2.4rem;"></i>
              <h4>Aprendizaje aplicado</h4>
              <p>Participa en proyectos, investigaciones y experiencias prácticas con impacto real.</p>
            </div>

          </div>
        </div>
      </div>

    </div><!-- row -->

  </div>
</section>


    </div>
  </section><!-- /Intro Section -->


  <!-- Sección de eventos disponibles (NEGRO + NARANJA) -->
  <section id="eventos-estudiante" class="section" style="background-color:#000; color:#fff;">
  <div class="container">

    <div class="section-title text-center">
      <span class="badge mb-2" style="background-color:#fa9b0b; color:#000;">Calendario de actividades</span>
      <h2 style="color:#fa9b0b;">Eventos tecnológicos disponibles</h2>
      <p style="color:#ccc;">Elige un evento para ver más detalles e inscribirte.</p>
    </div>

    <div class="row gy-4">

      <!-- COLUMNA IZQUIERDA -->
      <div class="col-lg-3">
        <div class="card border-0 shadow-sm mb-4" style="background-color:#111; color:#fff;">
          <div class="card-body">
            <h5 class="card-title" style="color:#fa9b0b;">Organiza tu semestre</h5>
            <p class="card-text small">
              Combina hackatones, talleres y ferias para reforzar tu formación académica con experiencia práctica.
            </p>
            <ul class="small">
              <li>Eventos de 1 a 3 días</li>
              <li>Actividades en laboratorios, auditorios y virtuales</li>
              <li>Orientados a todo publico</li>
            </ul>
          </div>
        </div>

        <div class="card border-0 shadow-sm" style="background-color:#111; color:#fff;">
          <div class="card-body">
            <h6 class="card-subtitle mb-2" style="color:#fa9b0b;">Líneas temáticas</h6>
            <ul class="small">
              <li>Inteligencia Artificial</li>
              <li>Ciberseguridad</li>
              <li>Desarrollo Web</li>
              <li>Blockchain y Web3</li>
              <li>Diseño UX/UI</li>
              <li>Proyectos de Ingeniería</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- COLUMNA DERECHA -->
      <div class="col-lg-9">
        <div class="row gy-4">

          <?php
          require_once __DIR__ . '/../app/Models/eventoModel.php';
          $eventoModel = new Evento();
          $eventos = $eventoModel->obtenerProximos();

          if (empty($eventos)):
          ?>
          <div class="col-12">
            <div class="alert alert-secondary">No hay eventos disponibles en este momento.</div>
          </div>
          <?php
          else:
          ?>

          <?php foreach ($eventos as $ev): ?>

            <?php
                // IMAGEN DE PORTADA
                $img = 'assets/img/events/default.webp';  // imagen por defecto

                if (!empty($ev['imagen_portada'])) {
                    // Quitar "/" inicial para que funcione como ruta relativa a /public
                    $img = ltrim($ev['imagen_portada'], '/');
                }
            ?>

          <div class="col-xl-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm" style="background-color:#111; color:#fff;">
              <div class="card-img-top position-relative overflow-hidden">
                <img src="<?= htmlspecialchars($img) ?>" class="img-fluid" alt="<?= htmlspecialchars($ev['titulo']) ?>">
                <span class="badge position-absolute top-0 start-0 m-2" style="background-color:#fa9b0b; color:#000;">
                  <?= htmlspecialchars($ev['modalidad'] ?? 'Evento') ?>
                </span>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="card-title" style="color:#fa9b0b;"><?= htmlspecialchars($ev['titulo']) ?></h5>
                <p class="small"><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($ev['fecha_hora_inicio']) ?></p>
                <p class="small"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($ev['lugar'] ?? 'Lugar por definir') ?></p>
                <p class="small"><?= htmlspecialchars(mb_substr($ev['descripcion'] ?? '', 0, 120)) ?></p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <a href="inscribirse.php?evento_id=<?= htmlspecialchars($ev['id']) ?>"
                    class="btn btn-sm"
                    style="background-color:#fa9b0b; border-color:#fa9b0b; color:#000;">
                    Inscribirme
                  </a>
                  <a href="ver_mas_evento.php?id=<?= htmlspecialchars($ev['id']) ?>" class="btn btn-link btn-sm text-decoration-none" style="color:#fa9b0b;">Ver detalle</a>
                </div>
              </div>
            </div>
          </div>

          <?php
            endforeach;
          endif;
          ?>

        </div>
      </div>

    </div>
  </div>
</section>

</main>

<?php include 'layout/footer.php'; ?>
