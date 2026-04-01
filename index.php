<?php
require_once 'config.php';

// Récupérer le solde actuel
$stmt = $pdo->query("SELECT solde FROM compte_depot WHERE id = 1");
$compte = $stmt->fetch();
$solde = $compte['solde'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ING BANK - Simulation de Virement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: #ff6200; } /* Couleur ING */
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-ing { background-color: #ff6200; color: white; border-radius: 25px; padding: 10px 30px; font-weight: bold; }
        .btn-ing:hover { background-color: #e55800; color: white; }
        .solde-container { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; border-left: 5px solid #ff6200; }
        .logo-ing { height: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="logo_ing.jpg" alt="ING Logo" class="logo-ing bg-white p-1 rounded">
            <span class="ms-2 fw-bold">ING BANK</span>
        </a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="solde-container">
                <h5 class="text-muted mb-1">Compte de dépôt</h5>
                <h2 class="fw-bold text-dark"><?php echo number_format($solde, 2, ',', ' '); ?> €</h2>
            </div>

            <div class="card p-4">
                <h4 class="mb-4 text-center fw-bold" style="color: #333;">Effectuer un virement</h4>
                
                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success">Virement effectué avec succès et email envoyé au bénéficiaire !</div>
                <?php endif; ?>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Une erreur est survenue lors de l'envoi de l'email. Veuillez vérifier la configuration SMTP.</div>
                <?php endif; ?>

                <form action="process_virement.php" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom de l'émetteur</label>
                            <input type="text" name="emetteur_nom" class="form-control" placeholder="Ex: Jean Dupont" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom du bénéficiaire</label>
                            <input type="text" name="beneficiaire_nom" class="form-control" placeholder="Ex: Marie Curie" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gmail du bénéficiaire</label>
                        <input type="email" name="beneficiaire_email" class="form-control" placeholder="exemple@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">IBAN / RIB</label>
                        <input type="text" name="iban_rib" class="form-control" placeholder="FR76 3000 1000 ..." required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Montant (€)</label>
                            <input type="number" step="0.01" name="montant" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date/Heure d'envoi</label>
                            <input type="datetime-local" name="date_envoi" class="form-control" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-ing">Confirmer le virement</button>
                    </div>
                </form>
            </div>

            <div class="mt-5 text-center">
                <a href="admin_virements.php" class="text-muted text-decoration-none small">Accéder à la gestion des virements (Admin)</a>
            </div>

        </div>
    </div>
</div>

<footer class="mt-5 py-4 text-center text-muted small">
    &copy; <?php echo date('Y'); ?> ING BANK N.V. Tous droits réservés.
</footer>

</body>
</html>
