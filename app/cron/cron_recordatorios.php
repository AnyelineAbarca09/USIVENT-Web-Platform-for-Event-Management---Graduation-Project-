<?php
declare(strict_types=1);

date_default_timezone_set('America/Costa_Rica');

require_once __DIR__ . '/../db/connection.php';
require_once __DIR__ . '/../helpers/mail.php';

$pdo = (new Connection())->connect();

/**
 * CONFIGURACIÓN
 * --------------
 * Se asume que este script se ejecuta cada 5 o 10 minutos.
 * Por eso se usan "ventanas" alrededor de 24h y 1h.
 */

// ventana de tolerancia (en minutos) alrededor del objetivo
//10
$ventanaMinutos = 2;

// 24h = 1440 minutos
// 24 * 60 = 1440
$target24 = 5;

// 1h = 60 minutos
//60
$target1 = 10;

// Traer inscripciones de eventos futuros y activos que aún no han enviado todos los recordatorios
$sql = "
  SELECT 
      i.id,
      i.email,
      i.nombre,
      i.recordatorio_24h_enviado,
      i.recordatorio_1h_enviado,
      e.id                AS evento_id,
      e.titulo            AS evento_titulo,
      e.fecha_hora_inicio AS fecha_hora_inicio,
      e.lugar             AS lugar
  FROM inscripciones i
  INNER JOIN eventos e ON e.id = i.evento_id
  WHERE e.fecha_hora_inicio > NOW()   -- solo eventos futuros
    AND e.estado = 1                  -- solo eventos activos
    AND i.email IS NOT NULL
    AND i.email <> ''
";
$stmt = $pdo->query($sql);
$inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($inscripciones as $row) {

    $fechaEvento = new DateTime($row['fecha_hora_inicio'], new DateTimeZone('America/Costa_Rica'));
    $ahora       = new DateTime('now', new DateTimeZone('America/Costa_Rica'));

    $diffSeg = $fechaEvento->getTimestamp() - $ahora->getTimestamp();
    $diffMin = $diffSeg / 60;

    // ---------- RECORDATORIO 24 HORAS ----------
    if (
        (int)$row['recordatorio_24h_enviado'] === 0 &&
        $diffMin <= ($target24 + $ventanaMinutos) &&
        $diffMin >= ($target24 - $ventanaMinutos)
    ) {
        $ok = enviarRecordatorio(
            tipo: '24h',
            email: $row['email'],
            nombreInscrito: $row['nombre'],
            nombreEvento: $row['evento_titulo'],
            fechaEventoRaw: $row['fecha_hora_inicio'],
            lugar: $row['lugar'] ?? null
        );

        if ($ok) {
            $upd = $pdo->prepare("UPDATE inscripciones SET recordatorio_24h_enviado = 1 WHERE id = :id");
            $upd->execute([':id' => $row['id']]);
        }
    }

    // ---------- RECORDATORIO 1 HORA ----------
    if (
        (int)$row['recordatorio_1h_enviado'] === 0 &&
        $diffMin <= ($target1 + $ventanaMinutos) &&
        $diffMin >= ($target1 - $ventanaMinutos)
    ) {
        $ok = enviarRecordatorio(
            tipo: '1h',
            email: $row['email'],
            nombreInscrito: $row['nombre'],
            nombreEvento: $row['evento_titulo'],
            fechaEventoRaw: $row['fecha_hora_inicio'],
            lugar: $row['lugar'] ?? null
        );

        if ($ok) {
            $upd = $pdo->prepare("UPDATE inscripciones SET recordatorio_1h_enviado = 1 WHERE id = :id");
            $upd->execute([':id' => $row['id']]);
        }
    }
}

/**
 * Usa el mismo PHPMailer que ya tienes mediante sendMail()
 */
function enviarRecordatorio(
    string $tipo,
    string $email,
    string $nombreInscrito,
    string $nombreEvento,
    string $fechaEventoRaw,
    ?string $lugar = null
): bool
{
    // Formatear fecha para el correo
    $dt = new DateTime($fechaEventoRaw, new DateTimeZone('America/Costa_Rica'));
    $fechaEvento = $dt->format('d/m/Y H:i');

    $lugarTexto = $lugar !== null && $lugar !== ''
        ? htmlspecialchars($lugar, ENT_QUOTES, 'UTF-8')
        : 'Por definir';

    $nombreEsc   = htmlspecialchars($nombreInscrito, ENT_QUOTES, 'UTF-8');
    $eventoEsc   = htmlspecialchars($nombreEvento, ENT_QUOTES, 'UTF-8');
    $fechaEsc    = htmlspecialchars($fechaEvento, ENT_QUOTES, 'UTF-8');

    // Asunto según tipo
    $asunto = match ($tipo) {
        '24h' => 'Recordatorio: falta 1 día para el evento - ' . $nombreEvento,
        '1h'  => 'Recordatorio: falta 1 hora para el evento - ' . $nombreEvento,
        default => 'Recordatorio de evento - ' . $nombreEvento,
    };

    // Cuerpo HTML similar al de confirmación
    if ($tipo === '24h') {
        $intro = 'Te recordamos que mañana tienes el siguiente evento:';
    } elseif ($tipo === '1h') {
        $intro = 'Te recordamos que en aproximadamente 1 hora inicia el siguiente evento:';
    } else {
        $intro = 'Te recordamos tu inscripción al siguiente evento:';
    }

    $body = '
        <h2>Recordatorio de evento</h2>
        <p>Hola ' . $nombreEsc . ',</p>
        <p>' . $intro . '</p>
        <p>
            <strong>Evento:</strong> ' . $eventoEsc . '<br>
            <strong>Fecha y hora:</strong> ' . $fechaEsc . '<br>
            <strong>Lugar:</strong> ' . $lugarTexto . '
        </p>
        <p>Gracias por participar.<br>Equipo USIVENT</p>
    ';

    // Usa tu helper PHPMailer existente
    try {
        return sendMail($email, $asunto, $body);
    } catch (Throwable $e) {
        // Si hay error, puedes loguearlo sin romper el cron
        error_log('Error enviando recordatorio (' . $tipo . ') a ' . $email . ': ' . $e->getMessage());
        return false;
    }
}

// Para depuración cuando lo abres en el navegador:
echo "Cron recordatorios ejecutado sin errores.";
