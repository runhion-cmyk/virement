<?php
require_once 'config.php';

// Importation de PHPMailer (installation manuelle sans Composer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Charger les fichiers de PHPMailer manuellement
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emetteur_nom = $_POST['emetteur_nom'];
    $beneficiaire_nom = $_POST['beneficiaire_nom'];
    $beneficiaire_email = $_POST['beneficiaire_email'];
    $iban_rib = $_POST['iban_rib'];
    $montant = $_POST['montant'];
    $date_envoi = $_POST['date_envoi'];

    // Enregistrement en base de données
    $sql = "INSERT INTO virements (emetteur_nom, beneficiaire_nom, beneficiaire_email, iban_rib, montant, date_envoi, statut)
            VALUES (?, ?, ?, ?, ?, ?, 'en_cours')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$emetteur_nom, $beneficiaire_nom, $beneficiaire_email, $iban_rib, $montant, $date_envoi]);
    $virement_id = $pdo->lastInsertId();

    // Création de l'instance PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        // Encodage et format
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);

        // Expéditeur et destinataire
        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($beneficiaire_email, $beneficiaire_nom);
        $mail->addReplyTo(FROM_EMAIL, FROM_NAME);

        // Ajout du logo en pièce jointe embarquée (CID)
        $mail->addEmbeddedImage($logo_path, 'logo_ing');

        // Sujet et contenu de l'email
        $subject = "Virement en cours de traitement";

        // Chemin du logo en local
        $logo_path = __DIR__ . '/logo_ing.jpg';

        // Template HTML de l'email
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
                .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #eee; padding: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { width: 150px; }
                .content { margin-bottom: 30px; }
                .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .table th, .table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                .table th { background-color: #f8f8f8; color: #ff6200; }
                .footer { font-size: 12px; color: #888; text-align: center; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <img src='cid:logo_ing' alt='ING BANK' class='logo' style='display: block; margin: 0 auto 20px auto;'>
                    <h2 style='color: #ff6200;'>Virement en cours</h2>
                </div>
                <div class='content'>
                    <p>Cher <strong>$beneficiaire_nom</strong>,</p>
                    <p>Nous vous informons que votre virement a bien été pris en compte et est actuellement en cours de traitement par les systèmes bancaires. Voici les détails ci-dessous :</p>

                    <table class='table'>
                        <tr><th>Nom de l'émetteur</th><td>$emetteur_nom</td></tr>
                        <tr><th>Nom du bénéficiaire</th><td>$beneficiaire_nom</td></tr>
                        <tr><th>IBAN / RIB</th><td>$iban_rib</td></tr>
                        <tr><th>Montant (€)</th><td><strong>" . number_format($montant, 2, ',', ' ') . " €</strong></td></tr>
                        <tr><th>Date/Heure d'envoi</th><td>$date_envoi</td></tr>
                    </table>
                </div>
                <div class='footer'>
                    Ceci est un message automatique de ING BANK. Merci de ne pas y répondre.<br>
                    &copy; " . date('Y') . " ING BANK N.V. Tous droits réservés.
                </div>
            </div>
        </body>
        </html>";

        $mail->Subject = $subject;
        $mail->Body    = $message;

        // Version texte brut pour les clients email ne supportant pas le HTML
        $altBody = strip_tags($message);
        $mail->AltBody = $altBody;

        // Envoi de l'email au bénéficiaire
        $mail->send();

        header("Location: index.php?success=1");
        exit();

    } catch (Exception $e) {
        // En cas d'erreur, on enregistre quand même le virement mais on affiche l'erreur
        error_log("Erreur d'envoi d'email : {$mail->ErrorInfo}");
        
        // Afficher l'erreur pour le débogage (à retirer en production)
        echo "<h1>Erreur d'envoi d'email</h1>";
        echo "<p><strong>Erreur :</strong> " . htmlspecialchars($mail->ErrorInfo) . "</p>";
        echo "<p><a href='index.php'>Retour au formulaire</a></p>";
        exit();
    }
}
?>
