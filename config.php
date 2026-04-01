<?php
// Configuration de la base de données pour XAMPP
$host = 'localhost';
$db   = 'ing_bank_db';
$user = 'root';
$pass = ''; // Par défaut vide sur XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Configuration de l'envoi d'email (À remplir par l'utilisateur dans XAMPP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'serviceclient.ingbank.info.fr@gmail.com');
define('SMTP_PASS', 'fksuyohrfvteuiak');
define('FROM_EMAIL', 'serviceclient.ingbank.info.fr@gmail.com');
define('FROM_NAME', 'ING BANK');
?>
