<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/../app/Middleware/auth_middleware.php';

// SOLO ADMIN
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: /Usivent_project/public/index.php?error=Sin_permisos");
    exit;
}

require_once __DIR__ . '/../app/db/connection.php';
$pdo = (new Connection())->connect();

/* ========= 1. VALIDAR Y CARGAR EVENTO ========= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Si no hay id válido, mandamos al listado
    header('Location: principal_eventos.php');
    exit();
}

$id = (int) $_GET['id'];

$sql = "
    SELECT 
        e.id,
        e.titulo,
        e.descripcion,
        e.contenido_html,
        e.modalidad,
        e.fecha_hora_inicio,
        e.fecha_hora_final,
        e.lugar,
        e.mensaje_bienvenida,
        e.estado,
        img.url_imagen AS imagen_portada
    FROM eventos e
    LEFT JOIN imagenes img
        ON img.evento_id = e.id
       AND img.enum_tipo = 'portada'
       AND img.estado = 1
    WHERE e.id = :id
      AND e.estado = 1
    LIMIT 1
";


$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$evento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$evento) {
    // Evento no existe o está inactivo
    header('HTTP/1.0 404 Not Found');
    echo "El evento no existe o está inactivo.";
    exit();
}

// Imagen de portada del evento (ruta relativa a /public)
$imagenPortada = 'assets/img/events/showcase-5.webp'; // imagen por defecto

if (!empty($evento['imagen_portada'])) {
    // quitamos "/" inicial si viniera como "/uploads/..."
    $imagenPortada = ltrim($evento['imagen_portada'], '/');
}


/* ========= 1.b CARGAR EXPOSITORES ASOCIADOS AL EVENTO ========= */
$sqlExp = "
    SELECT e.*
    FROM eventos_expositores ee
    INNER JOIN expositores e ON e.id = ee.expositor_id
    WHERE ee.evento_id = :id
      AND e.estado = 1
    ORDER BY e.nombre ASC
";

$stmtExp = $pdo->prepare($sqlExp);
$stmtExp->execute([':id' => $id]);
$expositoresEvento = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

/* ========= 2. HELPERS PARA FECHAS Y TEXTOS ========= */

function formatearFechaLarga(?string $fecha): string {
    if (!$fecha) return 'Fecha por definir';
    setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'es');
    $ts = strtotime($fecha);
    // Ej: 15 de marzo de 2026 - 05:30 p. m.
    return strftime('%e de %B de %Y - %I:%M %p', $ts);
}

function formatearRangoFechas(?string $inicio, ?string $fin): string {
    if (!$inicio && !$fin) return 'Fecha por definir';
    if ($inicio && !$fin) return formatearFechaLarga($inicio);
    if (!$inicio && $fin) return formatearFechaLarga($fin);

    $tsInicio = strtotime($inicio);
    $tsFin    = strtotime($fin);

    $dtInicio = new DateTime($inicio);
    $dtFin    = new DateTime($fin);

    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];

    $diaIni  = (int)$dtInicio->format('j') . ' de ' . $meses[(int)$dtInicio->format('n')] . ' de ' . $dtInicio->format('Y');
    $diaFin  = (int)$dtFin->format('j')   . ' de ' . $meses[(int)$dtFin->format('n')]   . ' de ' . $dtFin->format('Y');

    $horaIni = $dtInicio->format('h:i A'); // 09:31 AM
    $horaFin = $dtFin->format('h:i A');

    if ($diaIni === $diaFin) {
        // Mismo día
        return "$diaIni, de $horaIni a $horaFin";
    }

    return "Del $diaIni ($horaIni) al $diaFin ($horaFin)";
}

// Para el cosntador regresivo: YYYY/MM/DD (lo que espera el JS)
$dataCount = '';
if (!empty($evento['fecha_hora_inicio'])) {
    $dtInicio = new DateTime($evento['fecha_hora_inicio']);
    // Formato compatible con new Date() en JS
    $dataCount = $dtInicio->format('Y/m/d H:i:s');
}

// Fechas formateadas para mostrar
$textoRango = formatearRangoFechas($evento['fecha_hora_inicio'], $evento['fecha_hora_final']);

// Mensaje de bienvenida (opcional)
$mensajeBienvenida = $evento['mensaje_bienvenida'] ?? '';

// Lugar
$lugar = $evento['lugar'] ?: 'Lugar por definir';

// Modalidad
$modalidad = $evento['modalidad'] ?: 'Evento';

include 'layout/header.php';
?>

<main class="main">

    <!-- Hero Section -->
      <section id="hero"
              class="hero section dark-background"
              style="background-image: url('<?= htmlspecialchars($imagenPortada) ?>');
                      background-size: cover;
                      background-position: center;">


      <div class="background-overlay"></div>

      <div class="hero-content">

        <div class="container">

          <div class="row justify-content-center text-center">

            <div class="col-lg-10">

              <div class="hero-text">

                <!-- TÍTULO DEL EVENTO DESDE LA BD -->
                <h1 class="hero-title">
                  <?= htmlspecialchars($evento['titulo']) ?>
                </h1>

                <!-- SUBTÍTULO / DESCRIPCIÓN CORTA -->
                <p class="hero-subtitle">
                  <?= nl2br(htmlspecialchars($evento['descripcion'])) ?>
                </p>

                <!-- DETALLES RÁPIDOS: FECHA Y LUGAR -->
                <div class="event-details">
                  <div class="detail-item">
                    <i class="bi bi-calendar-event"></i>
                    <span><?= htmlspecialchars($textoRango) ?></span>
                  </div>
                  <div class="detail-item">
                    <i class="bi bi-geo-alt"></i>
                    <span><?= htmlspecialchars($lugar) ?></span>
                  </div>
                </div>
              </div>
            </div>

            <!-- CONTADOR REGRESIVO SINCRONIZADO CON fecha_hora_inicio -->
            <div class="countdown-section">

              <h3 class="countdown-label">El evento inicia en</h3>

              <div class="countdown d-flex justify-content-center"
                  <?php if ($dataCount): ?>
                    data-count="<?= htmlspecialchars($dataCount) ?>"
                  <?php endif; ?>
              >
                <div>
                  <h3 class="count-days">0</h3>
                  <h4>Días</h4>
                </div>
                <div>
                  <h3 class="count-hours">0</h3>
                  <h4>Horas</h4>
                </div>
                <div>
                  <h3 class="count-minutes">0</h3>
                  <h4>Minutos</h4>
                </div>
                <div>
                  <h3 class="count-seconds">0</h3>
                  <h4>Segundos</h4>
                </div>
              </div>

            </div>

            <!-- CTA: MISMOS BOTONES, PERO NOTA DINÁMICA SI HAY MENSAJE_BIENVENIDA -->
            <div class="cta-section">

             <div class="cta-buttons">
            <a href="inscribirse.php?evento_id=<?= $evento['id'] ?>" 
              class="btn btn-primary btn-cta"
              style="background-color:#fa9b0b; border-color:#fa9b0b; color:#fff;">
              Inscribirse
            </a>
          </div>

              <?php if (!empty($mensajeBienvenida)): ?>
                <p class="cta-note">
                  <?= nl2br(htmlspecialchars($mensajeBienvenida)) ?>
                </p>
              <?php else: ?>
                <p class="cta-note">
                  Limited to 200 executive participants • Early bird pricing ends January 31st
                </p>
              <?php endif; ?>

            </div>

            </div><!-- End col-lg-10 -->

        </div><!-- End container -->

      </div>

    </section><!-- /Hero Section -->

      <!-- Intro Section -->
      <section id="intro" class="intro section">

        <div class="container">

          <div class="row g-4">

            <div class="col-lg-6">
              <div class="content">
                <!-- TÍTULO DEL EVENTO -->
                <h2 class="event-title">
                  <?= htmlspecialchars($evento['titulo'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <!-- DESCRIPCIÓN BREVE -->
                <p class="event-short-description">
                  <?= html_entity_decode($evento['descripcion'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <!-- DESCRIPCIÓN LARGA (HTML DEL WYSIWYG) -->
                <div class="wysiwyg-content">
                  <?= $evento['contenido_html'] ?>
                </div>


              </div>
            </div>

            <div class="col-lg-6">
              <div class="visual-section">
                <div class="image-wrapper">
                  <img src="assets/img/events/showcase-5.webp" alt="Tech Summit" class="img-fluid">
                  <div class="gradient-overlay"></div>
                  <div class="floating-badge">
                    <i class="bi bi-calendar-event"></i>
                    <span>March 15-17, 2026</span>
                  </div>
                </div>

                </div>
              </div>
            </div>

          </div>

          

        </div>

      </section><!-- /Intro Section -->

      <!-- Featured Speakers Section -->
      <section id="featured-speakers" class="featured-speakers section">

        <!-- Section Title -->
        <div class="container section-title">
          <h2>Expositores del evento</h2>
          <p>Personas encargadas de desarrollar el contenido de este evento.</p>
        </div><!-- End Section Title -->

        <div class="container">

          <?php if (!empty($expositoresEvento)): ?>
            <div class="row gy-4 mt-4 justify-content-center text-center">

              <?php foreach ($expositoresEvento as $exp): ?>
                <div class="col-lg-3 col-md-6">
                  <div class="speaker-card compact">
                    <div class="speaker-image">
                      <!-- Aquí podés cambiar la imagen por una real cuando tengas fotos en BD -->
                      <div class="speaker-image">
                          <?php
                            // FOTO DEL EXPOSITOR
                            $fotoExpo = 'assets/img/events/speaker-11.webp'; // imagen por defecto

                            if (!empty($exp['foto_url'])) {
                                // Siempre normalizamos para que sea relativa a /public
                                $fotoExpo = ltrim($exp['foto_url'], '/');
                            }
                        ?>

                        <img src="<?= htmlspecialchars($fotoExpo) ?>"
                            alt="<?= htmlspecialchars($exp['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                            class="img-fluid">

                        <img src="<?= htmlspecialchars($fotoExpo) ?>"
                            alt="<?= htmlspecialchars($exp['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                            class="img-fluid">

                      </div>
                      <div class="speaker-overlay">
                        <div class="speaker-social">
                          <!-- Espacio para redes sociales si luego las guardás en BD -->
                        </div>
                      </div>
                    </div>

                    <div class="speaker-content">
                      <h4 class="speaker-name">
                        <?= htmlspecialchars($exp['nombre'], ENT_QUOTES, 'UTF-8') ?>
                      </h4>

                      <?php if (!empty($exp['especialidad'])): ?>
                        <p class="speaker-title">
                          <?= htmlspecialchars($exp['especialidad'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                      <?php endif; ?>

                      <?php if (!empty($exp['tema'])): ?>
                        <p class="speaker-company">
                          <?= htmlspecialchars($exp['tema'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>

            </div><!-- End row -->
          <?php else: ?>

            <p class="text-center">
              Este evento todavía no tiene expositores asociados.
            </p>

          <?php endif; ?>

        </div><!-- End container -->

      </section><!-- /Featured Speakers Section -->

    

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background">

      <div class="container">

        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h2 class="display-4 mb-4">Ready to Transform Your Professional Network?</h2>
            <p class="lead mb-5">Join industry leaders and innovators at the premier professional development conference. Secure your place among 5,000+ forward-thinking professionals from 25+ countries.</p>
          </div>
        </div>

        <div class="row justify-content-center mb-5">
          <div class="col-lg-10">
            <div class="stats-wrapper">
              <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                  <div class="stat-item">
                    <div class="stat-icon">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-number" data-purecounter-start="0" data-purecounter-end="5000" data-purecounter-duration="2">5000</div>
                    <div class="stat-label">Expected Attendees</div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="stat-item">
                    <div class="stat-icon">
                      <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="stat-number" data-purecounter-start="0" data-purecounter-end="85" data-purecounter-duration="2">85</div>
                    <div class="stat-label">Expert Speakers</div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="stat-item">
                    <div class="stat-icon">
                      <i class="bi bi-globe"></i>
                    </div>
                    <div class="stat-number" data-purecounter-start="0" data-purecounter-end="25" data-purecounter-duration="2">25</div>
                    <div class="stat-label">Countries Represented</div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="stat-item">
                    <div class="stat-icon">
                      <i class="bi bi-calendar-event"></i>
                    </div>
                    <div class="stat-number" data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="2">3</div>
                    <div class="stat-label">Days of Excellence</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-6 text-center">
            <div class="cta-content">
              <div class="security-note mt-4">
              </div>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Call To Action Section -->



    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">

      <div class="container-fluid">

        <div class="row gy-4 justify-content-center">

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-1.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-1.webp" title="Gallery 1" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-2.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-2.webp" title="Gallery 2" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-3.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-3.webp" title="Gallery 3" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-4.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-4.webp" title="Gallery 4" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-5.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-5.webp" title="Gallery 5" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-6.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-6.webp" title="Gallery 6" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-7.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-7.webp" title="Gallery 7" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="gallery-item h-100">
              <img src="assets/img/events/gallery-8.webp" class="img-fluid" alt="">
              <div class="gallery-links d-flex align-items-center justify-content-center">
                <a href="assets/img/events/gallery-8.webp" title="Gallery 8" class="glightbox preview-link"><i class="bi bi-arrows-angle-expand"></i></a>
                <a href="gallery-single.html" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div>
          </div><!-- End Gallery Item -->

        </div>

      </div>

    </section><!-- /Gallery Section -->

  </main>

<?php include 'layout/footer.php'; ?>