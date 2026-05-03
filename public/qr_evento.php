<?php

// Genera un QR SIN GD, redirigiendo a una API externa

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    echo "ID de evento inválido";
    exit;
}

// Detectar http/https y host
$esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$scheme  = $esHttps ? 'https' : 'http';
$host    = $_SERVER['HTTP_HOST'];

// /Usivent_project/public
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

//  URL A LA QUE DEBE LLEVAR EL QR 
$urlEvento = $scheme . '://' . $host . $basePath . '/ver_mas_evento.php?id=' . $id;

// API externa que genera la imagen PNG del QR
$qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=' . urlencode($urlEvento);

// Redirigimos directo a la imagen
header('Location: ' . $qrApiUrl);
exit;
