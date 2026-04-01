# Configuration de l'envoi d'email - ING BANK Virement

PHPMailer est déjà installé dans le dossier `phpmailer/`.

## Étape 1 : Configurer votre compte Gmail pour l'envoi SMTP

### 1.1 Créer un mot de passe d'application Gmail

1. Allez sur votre compte Google : https://myaccount.google.com/
2. Activez la **vérification en deux étapes** (si ce n'est pas déjà fait)
3. Allez dans **Sécurité** → **Mot de passe des applications**
4. Générez un nouveau mot de passe pour "Application de messagerie"
5. Copiez ce mot de passe (vous l'utiliserez dans `config.php`)

### 1.2 Modifier le fichier `config.php`

Ouvrez `config.php` et remplacez la valeur suivante :

```php
define('SMTP_PASS', 'votre-mot-de-passe-application');  // Mot de passe d'application (pas votre mot de passe normal)
```

**Votre adresse Gmail configurée :** `runhion@gmail.com`

## Étape 2 : Tester l'envoi d'email

1. Démarrez XAMPP (Apache et MySQL)
2. Assurez-vous que la base de données `ing_bank_db` est créée
3. Accédez à `http://localhost/ing_bank_virement(1)/index.php`
4. Remplissez le formulaire de virement
5. Le bénéficiaire recevra un email avec les détails du virement

## Dépannage

### L'email ne s'envoie pas ?

- Vérifiez que les identifiants SMTP dans `config.php` sont corrects
- Vérifiez que la vérification en deux étapes est activée sur votre compte Gmail
- Vérifiez que vous utilisez un **mot de passe d'application** (pas votre mot de passe normal)
- Consultez les logs d'erreur de PHP dans `xampp/apache/logs/error.log`

### Erreur de connexion SMTP ?

- Assurez-vous que votre pare-feu ne bloque pas le port 587
- Vérifiez que OpenSSL est activé dans `php.ini` (ligne `extension=openssl`)
