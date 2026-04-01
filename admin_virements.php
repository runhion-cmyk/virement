<?php
require_once 'config.php';

// Récupérer tous les virements
$stmt = $pdo->query("SELECT * FROM virements ORDER BY date_envoi DESC");
$virements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ING BANK - Administration des Virements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: #333; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .badge-en_cours { background-color: #ffc107; color: #000; }
        .badge-bloque { background-color: #dc3545; color: #fff; }
        .badge-debloque { background-color: #28a745; color: #fff; }
        .logo-ing { height: 40px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="logo_ing.jpg" alt="ING Logo" class="logo-ing bg-white p-1 rounded">
            <span class="ms-2 fw-bold">ING BANK - Administration</span>
        </a>
        <a href="index.php" class="btn btn-outline-light btn-sm">Retour au site</a>
    </div>
</nav>

<div class="container">
    <div class="card p-4">
        <h4 class="mb-4 fw-bold">Gestion des virements</h4>
        
        <?php if(isset($_GET['blocked'])): ?>
            <div class="alert alert-danger">Virement bloqué et email de blocage envoyé !</div>
        <?php endif; ?>
        
        <?php if(isset($_GET['unblocked'])): ?>
            <div class="alert alert-success">Virement débloqué et email de confirmation envoyé !</div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Émetteur</th>
                        <th>Bénéficiaire</th>
                        <th>Montant</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($virements as $v): ?>
                    <tr>
                        <td>#<?php echo $v['id']; ?></td>
                        <td><?php echo htmlspecialchars($v['emetteur_nom']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($v['beneficiaire_nom']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($v['beneficiaire_email']); ?></small>
                        </td>
                        <td class="fw-bold"><?php echo number_format($v['montant'], 2, ',', ' '); ?> €</td>
                        <td><?php echo date('d/m/Y H:i', strtotime($v['date_envoi'])); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $v['statut']; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $v['statut'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($v['statut'] == 'en_cours'): ?>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#blockModal<?php echo $v['id']; ?>">Bloquer</button>
                            <?php elseif($v['statut'] == 'bloque'): ?>
                                <a href="debloquer_virement.php?id=<?php echo $v['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Débloquer ce virement et envoyer un email au bénéficiaire ?')">Débloquer</a>
                            <?php elseif($v['statut'] == 'debloque'): ?>
                                <span class="text-muted small">Traité</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- Modal de blocage -->
                    <div class="modal fade" id="blockModal<?php echo $v['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="block_virement.php" method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Bloquer le virement #<?php echo $v['id']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="virement_id" value="<?php echo $v['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Frais de déblocage (€)</label>
                                            <input type="number" step="0.01" name="frais_deblocage" class="form-control" placeholder="Ex: 50.00" required>
                                        </div>
                                        <p class="text-muted small">Un email de blocage sera envoyé au bénéficiaire avec ces frais.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-danger">Confirmer le blocage</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
