
<?php

// En haut du fichier process_contact.php
$to = "guemilihajar@gmail.com"; // ← Remplacez par votre vrai email professionnel
$subjectPrefix = "[Interlog Trans] ";

// Configuration SMTP locale (pour XAMPP)
ini_set("SMTP", "localhost");
ini_set("smtp_port", "25");
ini_set("sendmail_from", "no-reply@interlogtrans.com");

// process_contact.php

// Configuration
$to = "votre_email@example.com"; // Remplacez par votre email
$subjectPrefix = "[Interlog Trans] ";

// Vérification de la méthode POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: contact.php?status=error");
    exit;
}

// Récupération des données du formulaire
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validation des champs obligatoires
if (empty($name) || empty($email) || empty($message) || empty($subject)) {
    header("Location: contact.php?status=error&reason=required_fields");
    exit;
}

// Validation de l'email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact.php?status=error&reason=invalid_email");
    exit;
}

// Construction du sujet de l'email
$emailSubject = $subjectPrefix;
switch ($subject) {
    case 'demande-devis':
        $emailSubject .= "Demande de devis";
        break;
    case 'suivi-commande':
        $emailSubject .= "Suivi de commande";
        break;
    case 'reclamation':
        $emailSubject .= "Réclamation";
        break;
    case 'information':
        $emailSubject .= "Demande d'information";
        case 'autre':
        $emailSubject .= "Autre demande";
        break;
    default:
        $emailSubject .= "Nouveau message";
}

// Construction du corps de l'email
$emailBody = "
<html>
<head>
    <title>$emailSubject</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #172554; color: white; padding: 10px 20px; }
        .content { padding: 20px; background-color: #f9f9f9; }
        .footer { margin-top: 20px; font-size: 0.8em; color: #777; }
        .label { font-weight: bold; color: #1e40af; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>$emailSubject</h2>
        </div>
        
        <div class='content'>
            <p><span class='label'>De:</span> $name</p>
            <p><span class='label'>Email:</span> $email</p>
            " . (!empty($phone) ? "<p><span class='label'>Téléphone:</span> $phone</p>" : "") . "
            <p><span class='label'>Message:</span></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        </div>
        
        <div class='footer'>
            <p>Cet email a été envoyé depuis le formulaire de contact du site Interlog Trans.</p>
        </div>
    </div>
</body>
</html>
";

// En-têtes de l'email
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Envoi de l'email
$mailSent = mail($to, $emailSubject, $emailBody, $headers);

// Redirection avec statut
if ($mailSent) {
    // Optionnel: Sauvegarde en base de données (voir étape 4)
    header("Location: contact.php?status=success");
} else {
    header("Location: contact.php?status=error&reason=mail_failed");
}
exit;
?>