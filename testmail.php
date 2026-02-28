<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 2; // Active debug
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'guemilihajar@gmail.com';   // ⚠️ ton Gmail
    $mail->Password   = 'dsxh zvdl jsyz fbdg'; // ⚠️ mot de passe d'application
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('guemilihajar@gmail.com', 'Test Localhost');
    $mail->addAddress('guemilihajar@gmail.com'); // Destinataire (même que toi pour test)

    $mail->isHTML(true);
    $mail->Subject = 'Test PHPMailer depuis localhost';
    $mail->Body    = 'Ceci est un test d’envoi de mail via PHPMailer + Gmail SMTP.';

    $mail->send();
    echo '✅ Message envoyé avec succès';
} catch (Exception $e) {
    echo "❌ Erreur : {$mail->ErrorInfo}";
}
