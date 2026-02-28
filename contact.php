<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['name']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['phone']);
    $sujet = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($nom) || empty($email) || empty($message)) {
        header("Location: contact.php?status=error&reason=required_fields");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?status=error&reason=invalid_email");
        exit();
    }

    


   

    $mail = new PHPMailer(true);
    try {
        // Debug SMTP
        $mail->SMTPDebug = 2;  
        $mail->Debugoutput = 'html'; 

        // Config SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'Interlog.trans@gmail.com';
        $mail->Password   = 'dbcy rsxw ksye cfcb'; // ⚠️ mot de passe d’application
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // 'tls' fonctionne aussi
        $mail->Port       = 587;

        // Ajouter options SSL pour contourner l'erreur de certificat (temporaire)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ]
        ];

        // Charset
        $mail->CharSet = 'UTF-8';

        // Expéditeur et destinataire
        $mail->setFrom('Interlog.trans@gmail.com', 'Interlog Trans');
        $mail->addAddress('Interlog.trans@gmail.com','Interlog Trans');
        $mail->addReplyTo($email, $nom); // le client pourra répondre directement


        // Contenu du mail
        $mail->isHTML(true);
        $mail->Subject = "Demande via formulaire : $sujet";
        $mail->Body    = "
            <b>Nom :</b> $nom <br>
            <b>Email :</b> $email <br>
            <b>Téléphone :</b> $telephone <br>
            <b>Sujet :</b> $sujet <br><br>
            <b>Message :</b><br>" . nl2br($message);

        $mail->send();
        header("Location: contact.php?status=success");
        exit();
    } catch (Exception $e) {
        // Pour debug : afficher l'erreur exacte si besoin
        // echo "Mailer Error: " . $mail->ErrorInfo;
        header("Location: contact.php?status=error&reason=mail_failed");
        exit();
    }
}

// Gestion affichage des alertes
$status = isset($_GET['status']) ? $_GET['status'] : '';
$message = '';

if ($status === 'success') {
    $message = '<div class="alert success">Votre message a été envoyé avec succès!</div>';
} elseif ($status === 'error') {
    $reason = isset($_GET['reason']) ? $_GET['reason'] : '';
    switch ($reason) {
        case 'required_fields':
            $message = '<div class="alert error">Veuillez remplir tous les champs obligatoires.</div>';
            break;
        case 'invalid_email':
            $message = '<div class="alert error">Veuillez entrer une adresse email valide.</div>';
            break;
        case 'mail_failed':
            $message = '<div class="alert error">Échec de l\'envoi du mail.</div>';
            break;
    }
}
?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interlog Trans - Contact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Reset */
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden; /* empêche scroll horizontal */
            font-family: Arial, sans-serif;
        }

        /* Header */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            height:80px;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: none;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0.5rem 2rem;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 5rem;
        }

        .header-cta {
            background-color: #172554;
            color: white;
            padding: 0.6rem 1.5rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .header-cta:hover {
            background-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

                /*header*/

        .logo {
            display: flex;
            align-items: center;
            gap: 0;
        }

        .logo img {
            height: 70px; 
            width: 70;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
    background: transparent; /* Supprime tout fond */
    mix-blend-mode: multiply;
    transform: scale(1.5);
    margin-right: 15px;;
        }

        .logo img:hover {
            transform: scale(1.25);
        }  

        .logo-text {
            font-size: 1.7rem;
            font-weight: bold;
            color: #172554;
            letter-spacing: -0.5px;
            font-style: italic;
            transition: transform 0.3s ease;
            position: relative;
            top: 5px; 
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .nav-links a {
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.15rem; 
            transition: color 0.3s ease;
            position: relative;
            white-space: nowrap;    
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        /* Hero Contact */
         .contact-hero {
            background: linear-gradient(rgba(0, 51, 102, 0.8), rgba(0, 82, 164, 0.8)),url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') center/cover no-repeat;
            color: white;
            padding: 200px 40px 100px;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .contact-hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease;
        }

        /* Container Contact */
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .contact-info {
           background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border-left: 5px solid #2563eb;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.8s ease forwards 0.3s;
        }

        .contact-info h2 {
            color: #1e40af;
            margin-bottom: 20px;
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 10px;
        }

        .contact-info h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #3b82f6;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            padding: 10px;
            border-radius: 5px;
        }

        .info-item:hover {
            background: rgba(59, 130, 246, 0.1);
            transform: translateX(5px);
        }

        .info-icon {
            font-size: 1.5rem;
            color: #3b82f6;
            margin-right: 15px;
            min-width: 30px;
            background: rgba(59, 130, 246, 0.1);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-content h3 {
            color: #1e3a8a;
            margin-bottom: 5px;
            font-size: 1.2rem;
        }

        .info-content p {
            color: #4b5563;
            line-height: 1.6;
        }

        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border-right: 5px solid #2563eb;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.8s ease forwards 0.5s;
        }

        .contact-form h2 {
            color: #1e40af;
            margin-bottom: 20px;
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 10px;
        }

        .contact-form h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #3b82f6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e3a8a;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 1rem;
            transition: all 0.3s;
            background: #f9fafb;
        }

        .form-control:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            background: white;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .map-container {
            grid-column: 1 / -1;
            margin-top: 20px;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            animation: fadeInUp 0.8s ease forwards 0.7s;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }       

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
            .nav-right {
                gap: 2rem;
            }
            .nav-links {
                gap: 1rem;
            }
        }


        /*footer*/

:root {
    --dark-color: #2c3e50;
    --primary-color: #5978b6;
}

        /*footer*/
 footer {
            background-color: var(--dark-color);
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        
        
        .footer-container .footer-column img {
    height: 150px; 
    width: auto;
    margin-bottom: 1rem;
}

        .footer-column img {
            height: 50px;
            width: auto;
            margin-bottom: 1rem;

        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: var(--primary-color);
        }
        
        .footer-column p {
            margin-bottom: 1rem;
            color: #bdc3c7;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #bdc3c7;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            nav ul {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background-color: var(--dark-color);
                flex-direction: column;
                padding: 1rem 0;
                box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            }
            
            nav ul.show {
                display: flex;
            }
            
            nav ul li {
                margin: 0;
                text-align: center;
                padding: 0.5rem 0;
            }
            
            .hero {
                padding: 3rem 1rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
            
            .newsletter-input {
                border-radius: 4px;
                margin-bottom: 0.5rem;
            }
            
            .newsletter-btn {
                border-radius: 4px;
                padding: 0.8rem;
            }
        }

        .footer-bottom {
    text-align: center;
    padding-top: 2rem;
    margin-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    color: #bdc3c7;
    font-size: 0.9rem;
}

.contact-label {
    font-size: 0.9rem;
    font-weight: 1000;
    color: white; 
    margin-bottom: 0.2rem;
}

.footer-column p {
    margin-bottom: 0.8rem;
    color: #bdc3c7;
    display: flex;
    align-items: center;
    gap: 8px;
}

.footer-column p i {
    color: var(--primary-color);
    font-size: 16px;
}

.footer-column img {
    margin-bottom: 0.5rem;
}

.footer-column p.description {
    margin-top: 0.5rem;
}
.footer-bottom a {
    color: #ffffff; /* blanc pur */
    text-decoration: none; /* enlever le soulignement */
    transition: color 0.3s;
}

.footer-bottom a:hover {
    color: var(--primary-color); /* couleur principale au survol */
}


    </style>

</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo">
            <img src="images/354977977_279163651247304_5514745289828467982_n-removebg-preview (2).png"
            alt="Interlog Trans Logo" >                <span class="logo-text"></span>
            </div>
            <div class="nav-right">
            <ul class="nav-links">
                <li><a href="interlog.html">Accueil</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="À Propos.html">À Propos</a></li>
                <li><a href="News.html">News</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        </nav>
    </header>

    <!-- Hero -->
    <section class="contact-hero">
        <h1>Contactez-nous</h1>
        <p>Nous sommes à votre écoute pour répondre à toutes vos questions</p>
    </section>

    <!-- Contact Container -->
    <div class="contact-container">
<!-- Informations de contact -->
        <div class="contact-info">
            <h2><i class="fas fa-address-card"></i> Nos coordonnées</h2>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="info-content">
                    <h3>Adresse</h3>
                    <p>GZENAYA-Route de Rabat Km 12 Lot Zouhor N° 9 <br>TANGER, MAROC</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="info-content">
                    <h3>Téléphone</h3>
                    <p>+212 6 61 81 27 58<br>+212 6 77 16 87 41</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-content">
                    <h3>Email</h3>
                    <p>contact@interlogtrans.com<br>commercial@interlogtrans.com</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-clock"></i></div>
                <div class="info-content">
                    <h3>Horaires d'ouverture</h3>
                    <p>Lundi - Vendredi : 9h00 - 17h00<br>Samedi : 9h00 - 13h00</p>
                </div>
            </div>
        </div>

<!-- Formulaire de contact -->
        <div class="contact-form">
            <h2><i class="fas fa-paper-plane"></i> Envoyez-nous un message</h2>
            <form id="contactForm" action="contact.php" method="POST">
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Nom complet</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="phone"><i class="fas fa-phone"></i> Téléphone</label>
                    <input type="tel" id="phone" name="phone" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="subject"><i class="fas fa-tag"></i> Sujet</label>
                    <select id="subject" name="subject" class="form-control" required>
                        <option value="">-- Sélectionnez un sujet --</option>
                        <option value="demande-devis">Demande de devis</option>
                        <option value="suivi-commande">Suivi de commande</option>
                        <option value="reclamation">Réclamation</option>
                        <option value="information">Demande d'information</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message"><i class="fas fa-comment"></i> Message</label>
                    <textarea id="message" name="message" class="form-control" required placeholder="Écrivez vos questions..."></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>
        
        <!-- Carte Google Maps - Zone Industrielle Gzenaya, Tanger -->
<div class="map-container">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3291.600780529027!2d-5.879657924383354!3d35.72767237256511!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd0b87c6725c9b21%3A0x2cd9e5a20d9a327!2sZone%20Industrielle%20Gzenaya!5e0!3m2!1sfr!2sma!4v1726242000000!5m2!1sfr!2sma" 
    width="600" 
    height="450" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>



    </div>
        

       

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-column">
            <img src="images/logoInterlogRemoved.png" class="footer-logo" alt="Interlog Trans Logo" >
            <span class="logo-text"></span>                
            <p>Interlog Trans est une entreprise spécialisée <br>dans les solutions logistiques innovantes pour <br>simplifier et optimiser vos transports et vos <br>livraisons.</p>
                
                <div class="social-links">
                    <a href="#" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                    <a href="https://ma.linkedin.com/company/interlog-trans" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.instagram.com/interlog.trans/" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            
            <div class="footer-column">
                <h3>Contact</h3>

                <p class="contact-label">Visitez-nous</p>
                <p><i class="fas fa-map-marker-alt"></i> GZENAYA-Route de Rabat Km 12 Lot  Zouhor  N° 9 TANGER, MAROC</p>

                <p class="contact-label">Appelez-nous</p>
                <p><i class="fas fa-phone"></i> +212 6 61 81 27 58 <br> +212 6 77 16 87 41</p>

                <p class="contact-label">Écrivez-nous</p>
                <p><i class="fas fa-envelope"></i> contact@interlogtrans.com</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 INTERLOG TRANS. Tous droits réservés. | <a href="#">Mentions légales</a> | <a href="#">Politique de confidentialité</a></p>
        </div>
    </footer>

     <script>
        // Animation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des éléments
            const animatedElements = document.querySelectorAll('.contact-info, .contact-form, .map-container');
            
            animatedElements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, 300 * index);
            });
            
            // Effet hover sur les éléments de contact
            const contactItems = document.querySelectorAll('.info-item');
            contactItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
            
            // Validation du formulaire
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    //e.preventDefault();//
                    
                    // Validation simple
                    const name = document.getElementById('name').value;
                    const email = document.getElementById('email').value;
                    const message = document.getElementById('message').value;
                    
                    if (name && email && message) {
                        // Animation de succès
                        const submitBtn = document.querySelector('.submit-btn');
                        submitBtn.innerHTML = '<i class="fas fa-check"></i> Message envoyé!';
                        submitBtn.style.backgroundColor = '#10b981';
                        
                        // Réinitialisation après 3 secondes
                        setTimeout(() => {
                            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Envoyer le message';
                            submitBtn.style.backgroundColor = '';
                            contactForm.reset();
                        }, 3000);
                    } else {
                        alert('Veuillez remplir tous les champs obligatoires.');
                    }
                });
            }
            
            // Animation du header au scroll
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                if (window.scrollY > 50) {
                    header.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
                    header.style.padding = '0.3rem 2rem';
                } else {
                    header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
                    header.style.padding = '0.5rem 2rem';
                }
            });
        });
    </script>
</body>
</html>
