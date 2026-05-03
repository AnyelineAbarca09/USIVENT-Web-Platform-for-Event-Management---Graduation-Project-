<?php
session_start();

require_once __DIR__ . '/../app/db/connection.php';
require_once __DIR__ . '/../app/helpers/mail.php';


$pdo = (new Connection())->connect();

// 1. Validar evento
$evento_id = isset($_GET['evento_id']) ? (int) $_GET['evento_id'] : 0;
if ($evento_id <= 0) {
    header('Location: index.php');
    exit;
}

$stmtEv = $pdo->prepare("SELECT id, titulo, fecha_hora_inicio, lugar 
                         FROM eventos 
                         WHERE id = :id AND estado = 1");
$stmtEv->execute([':id' => $evento_id]);
$evento = $stmtEv->fetch(PDO::FETCH_ASSOC);

if (!$evento) {
    header('Location: index.php');
    exit;
}

// 2. Datos de sesión
$isLogged = isset($_SESSION['usuario']);
$errores  = [];
$exito    = false;

// 3. Procesar POST (confirmación / formulario invitado)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($isLogged) {
        // Usuario con cuenta: NO mostramos campos, solo confirmación.
        $usuario    = $_SESSION['usuario'];
        $usuario_id = $usuario['id']        ?? null;
        $nombre     = $usuario['nombre']    ?? '';
        $email      = $usuario['email']     ?? null;  // puede ser null
        $idUsuario  = $usuario['idUsuario'] ?? null;

    } else {
        // Invitado
        $nombre    = trim($_POST['nombre'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $idUsuario = trim($_POST['idUsuario'] ?? '');

        if ($nombre === '') {
            $errores[] = 'El nombre completo es obligatorio.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido.';
        }
        if ($idUsuario === '') {
            $idUsuario = null; // opcional
        }

        $usuario_id = null;
    }

    // 4. Si no hay errores de validación, revisar duplicados
    if (empty($errores)) {

        if ($isLogged) {
            $sqlCheck = "SELECT id 
                         FROM inscripciones 
                         WHERE evento_id = :evento_id 
                           AND usuario_id = :usuario_id 
                           AND estado = 1 
                         LIMIT 1";
            $paramsCheck = [
                ':evento_id'  => $evento_id,
                ':usuario_id' => $usuario_id,
            ];
        } else {
            $sqlCheck = "SELECT id 
                         FROM inscripciones 
                         WHERE evento_id = :evento_id 
                           AND usuario_id IS NULL 
                           AND email = :email 
                           AND estado = 1 
                         LIMIT 1";
            $paramsCheck = [
                ':evento_id' => $evento_id,
                ':email'     => $email,
            ];
        }

        $stCheck = $pdo->prepare($sqlCheck);
        $stCheck->execute($paramsCheck);

        if ($stCheck->fetch()) {
            $errores[] = 'Ya estás inscrito en este evento.';
        } else {
            // 5. Insertar inscripción
            $stmtIns = $pdo->prepare("
                INSERT INTO inscripciones (evento_id, usuario_id, nombre, email, idUsuario, estado)
                VALUES (:evento_id, :usuario_id, :nombre, :email, :idUsuario, 1)
            ");

            $stmtIns->execute([
                ':evento_id'  => $evento_id,
                ':usuario_id' => $usuario_id,
                ':nombre'     => $nombre,
                ':email'      => $email,
                ':idUsuario'  => $idUsuario,
            ]);

            $exito = true;
            // Enviar correo de confirmación si hay email
            if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                $asunto = 'Confirmación de inscripción - ' . $evento['titulo'];

                $body = '
                    <h2>Inscripción confirmada</h2>
                    <p>Hola ' . htmlspecialchars($nombre) . ',</p>
                    <p>Tu inscripción al siguiente evento ha sido registrada correctamente:</p>
                    <p>
                        <strong>Evento:</strong> ' . htmlspecialchars($evento['titulo']) . '<br>
                        <strong>Fecha y hora:</strong> ' . htmlspecialchars($evento['fecha_hora_inicio']) . '<br>
                        <strong>Lugar:</strong> ' . htmlspecialchars($evento['lugar'] ?? 'Por definir') . '
                    </p>
                    <p>Gracias por participar.<br>Equipo USIVENT</p>
                ';

                // Ignoramos el resultado; si falla el correo no afecta la inscripción
                sendMail($email, $asunto, $body);
            }

        }
    }
}

include 'layout/header.php';
?>

<style>
  /* Fondo del header como en login */
  #header {
    background: rgba(0,0,0,0.70) !important;
    backdrop-filter: blur(4px);
  }

  /* Fondo animado igual que login */
  .animated-bg {
    background: linear-gradient(135deg, #0b0b10, #1c0f0f, #4a0f00, #fa9b0b);
    background-size: 400% 400%;
    animation: gradientMove 14s ease infinite;
  }

  @keyframes gradientMove {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  /* Card oscuro tipo login */
  .card-inscripcion-usivent {
    background: rgba(10,10,10,0.96);
    color:#fff;
  }

  /* Inputs oscuros, texto blanco y borde suave */
  .form-control.usivent-input {
    background-color: #111 !important;
    border-color: rgba(255,255,255,0.18) !important;
    color:#fff !important;
  }

  .form-control.usivent-input:focus {
    border-color: #fa9b0b !important;
    box-shadow: 0 0 0 0.15rem rgba(250,155,11,0.25);
  }

  /* Placeholder blanco */
  ::placeholder {
    color: rgba(255,255,255,0.80) !important;
    opacity: 1;
  }

  /* Textos auxiliares claros */
  .form-text.text-muted,
  .text-muted {
    color: rgba(255,255,255,0.75) !important;
  }

  /* Etiquetas de formulario en naranja USIVENT */
  label.form-label {
    color:#fa9b0b !important;
    font-weight:600;
  }

  /* Botón principal USIVENT */
  .btn-usivent {
    background-color:#fa9b0b !important;
    border-color:#fa9b0b !important;
    color:#000 !important;
    font-weight:600;
  }

  .btn-usivent:hover {
    filter: brightness(1.05);
  }

  /* Botón cancelar */
  .btn-outline-light {
    border-color: rgba(255,255,255,0.35) !important;
    color:#fff !important;
  }

  .btn-outline-light:hover {
    background: rgba(255,255,255,0.08) !important;
  }
</style>

<main class="main">

  <section class="section animated-bg"
    style="
      padding-top: 130px;
      padding-bottom: 60px;
      min-height: 100vh;
    ">

    <div class="container">

      <div class="row justify-content-center">
        <div class="col-lg-8">

          <div class="card border-0 shadow-lg rounded-4 card-inscripcion-usivent">

            <div class="card-body p-4">

              <h3 class="mb-3" style="color:#fa9b0b;">
                Inscripción al evento
              </h3>

              <!-- RECUADRO DEL EVENTO MÁS LEGIBLE -->
              <div class="mb-3 p-3 rounded-3"
                   style="
                     background: rgba(0,0,0,0.7);
                     border:1px solid rgba(250,155,11,0.6);
                   ">
                <h5 class="mb-1" style="color:#fa9b0b;">
                  <?= htmlspecialchars($evento['titulo']) ?>
                </h5>
                <p class="mb-0 small" style="color:#f0f0f0;">
                  <i class="bi bi-calendar-event"></i>
                  <?= htmlspecialchars($evento['fecha_hora_inicio']) ?>
                  &nbsp; | &nbsp;
                  <i class="bi bi-geo-alt"></i>
                  <?= htmlspecialchars($evento['lugar'] ?? 'Lugar por definir') ?>
                </p>
              </div>

              <?php if ($exito): ?>

                <div class="alert alert-success">
                  Tu inscripción se ha registrado correctamente.
                </div>

                <a href="index.php#eventos-estudiante" class="btn btn-usivent mt-2">
                  Volver a eventos
                </a>

              <?php else: ?>

                <?php if (!empty($errores)): ?>
                  <div class="alert alert-danger">
                    <ul class="mb-0">
                      <?php foreach ($errores as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <?php if ($isLogged): ?>
                  <?php
                    $usuario  = $_SESSION['usuario'];
                    $nombreU  = $usuario['nombre'] ?? 'Tu cuenta';
                    $emailU   = $usuario['email']  ?? '(sin correo registrado)';
                  ?>

                  <!-- SOLO CONFIRMACIÓN PARA USUARIO LOGUEADO -->
                  <p class="mb-3">
                    Te vas a inscribir a este evento con tu cuenta:
                  </p>

                  <div class="mb-3 p-3 rounded-3"
                       style="background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.08);">
                    <p class="mb-1"><strong>Nombre:</strong> <?= htmlspecialchars($nombreU) ?></p>
                    <p class="mb-0"><strong>Correo:</strong> <?= htmlspecialchars($emailU) ?></p>
                  </div>

                  <form method="POST" class="d-flex justify-content-between mt-3">
                    <a href="index.php#eventos-estudiante" class="btn btn-outline-light">
                      Cancelar
                    </a>
                    <button type="submit" class="btn btn-usivent">
                      Confirmar inscripción
                    </button>
                  </form>

                <?php else: ?>
                  <!-- Formulario para invitado (MISMO CÓDIGO, SOLO ESTILO) -->
                  <p class="mb-3">
                    Completa tus datos para inscribirte al evento.
                  </p>

                  <form method="POST" class="row g-3">

                    <div class="col-12">
                      <label for="nombre" class="form-label">Nombre completo</label>
                      <input type="text" name="nombre" id="nombre"
                             class="form-control usivent-input"
                             value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                             required>
                    </div>

                    <div class="col-md-6">
                      <label for="email" class="form-label">Correo electrónico</label>
                      <input type="email" name="email" id="email"
                             class="form-control usivent-input"
                             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                             required>
                    </div>

                    <div class="col-md-6">
                      <label for="idUsuario" class="form-label">
                        ID Universidad (opcional)
                      </label>
                      <input type="text" name="idUsuario" id="idUsuario"
                             class="form-control usivent-input"
                             value="<?= htmlspecialchars($_POST['idUsuario'] ?? '') ?>">
                      <div class="form-text text-muted">
                        Si eres estudiante, puedes indicar tu número de identificación.
                      </div>
                    </div>

                    <div class="col-12 d-flex justify-content-between mt-3">
                      <a href="index.php#eventos-estudiante" class="btn btn-outline-light">
                        Cancelar
                      </a>
                      <button type="submit" class="btn btn-usivent">
                        Inscribirme
                      </button>
                    </div>

                  </form>

                <?php endif; ?>

              <?php endif; ?>

            </div>

          </div>

        </div>
      </div>

    </div>
  </section>
</main>

<?php include 'layout/footer.php'; ?>
