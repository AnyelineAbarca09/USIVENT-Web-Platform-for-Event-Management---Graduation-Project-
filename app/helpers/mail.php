<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;   // ← añade esta línea

require_once __DIR__ . '/../libs/phpmailer/load.php';

function sendMail($email, $asunto, $body): bool
{
    $mail = new PHPMailer(exceptions: true);

    try {
        // Debug TEMPORAL (mientras probamos)
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;   // ← muestra detalle en pantalla
        //$mail->Debugoutput = 'html';

        // Solo temporal en local:
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        // Configuración SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'cristopher.vivaimagen@gmail.com';
        $mail->Password   = 'glvbtvdaddubsvbj';   // tu App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Remitente y destinatario
        $mail->setFrom('cristopher.vivaimagen@gmail.com', 'USIVENT');
        $mail->addAddress($email);

        // Contenido
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $body;

        $mail->send();
        return true;

    } catch (Exception $e) {
        // MOSTRAR el error mientras probamos
        echo 'Error enviando correo: ' . $mail->ErrorInfo;
        return false;
    }
}
