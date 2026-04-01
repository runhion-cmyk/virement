<?php
require_once 'config.php';

// Importation de PHPMailer (installation manuelle sans Composer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Charger les fichiers de PHPMailer manuellement
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (isset($_GET['id'])) {
    $virement_id = $_GET['id'];

    // Récupérer les détails du virement
    $stmt = $pdo->prepare("SELECT * FROM virements WHERE id = ?");
    $stmt->execute([$virement_id]);
    $v = $stmt->fetch();

    if ($v && $v['statut'] == 'bloque') {
        // Mettre à jour le statut
        $update = $pdo->prepare("UPDATE virements SET statut = 'debloque' WHERE id = ?");
        $update->execute([$virement_id]);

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
            $mail->addAddress($v['beneficiaire_email'], $v['beneficiaire_nom']);
            $mail->addReplyTo(FROM_EMAIL, FROM_NAME);

            // Ajout du logo en pièce jointe embarquée (CID)
            $logo_path = __DIR__ . '/logo_ing.jpg';
            $mail->addEmbeddedImage($logo_path, 'logo_ing');

            // Sujet et contenu de l'email
            $subject = "Virement débloqué - En cours de traitement";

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
                    .table th { background-color: #f8f8f8; color: #28a745; }
                    .footer { font-size: 12px; color: #888; text-align: center; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; }
                    .success { color: #28a745; font-weight: bold; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <img src='cid:logo_ing' alt='ING BANK' class='logo' style='display: block; margin: 0 auto 20px auto;'>
                        <h2 style='color: #28a745;'>Virement Débloqué</h2>
                    </div>
                    <div class='content'>
                        <p>Cher <strong>" . htmlspecialchars($v['beneficiaire_nom']) . "</strong>,</p>
                        <p class='success'>Bonne nouvelle ! Votre virement a été débloqué et est maintenant en cours de traitement.</p>

                        <table class='table'>
                            <tr><th>Émetteur</th><td>" . htmlspecialchars($v['emetteur_nom']) . "</td></tr>
                            <tr><th>Bénéficiaire</th><td>" . htmlspecialchars($v['beneficiaire_nom']) . "</td></tr>
                            <tr><th>Montant</th><td><strong>" . number_format($v['montant'], 2, ',', ' ') . " €</strong></td></tr>
                            <tr><th>Date/Heure</th><td>" . $v['date_envoi'] . "</td></tr>
                            <tr><th>Statut</th><td class='success'>Débloqué</td></tr>
                        </table>

                        <p style='margin-top: 20px;'>Le montant sera crédité sur votre compte sous 24 à 48 heures ouvrables.</p>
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
            $mail->AltBody = strip_tags($message);

            // Envoi de l'email au bénéficiaire
            $mail->send();

            header("Location: admin_virements.php?unblocked=1");
            exit();

        } catch (Exception $e) {
            // En cas d'erreur, on affiche l'erreur pour le débogage
            error_log("Erreur d'envoi d'email : {$mail->ErrorInfo}");
            echo "<h1>Erreur d'envoi d'email</h1>";
            echo "<p><strong>Erreur :</strong> " . htmlspecialchars($mail->ErrorInfo) . "</p>";
            echo "<p><a href='admin_virements.php'>Retour à l'administration</a></p>";
            exit();
        }
    } else {
        // Virement non trouvé ou déjà débloqué
        header("Location: admin_virements.php");
        exit();
    }
} else {
    header("Location: admin_virements.php");
    exit();
}
?>
