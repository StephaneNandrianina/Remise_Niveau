<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = $_GET['id'] ?? '';

$equipement = null;

$prets=  [];

if ((int) $id > 0 && ctype_digit((string) $id)) {
    $sql = "SELECT id, reference, designation, etat
            FROM equipements
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $equipement = $stmt->fetch();
}
if (!$equipement) {
    http_response_code(404);
} else {
    $sql = "SELECT
                emprunteur,
                date_sortie,
                date_retour_prevue,
                date_retour_effective
            FROM prets
            WHERE equipement_id = ?
            ORDER BY date_sortie DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $prets = $stmt->fetchAll();
}

$titrePage = 'Détail de l’équipement | Prêt de matériel';
$pageActive = 'equipements';

require __DIR__ . '/inc/header.php';
?>


<main class="container my-5">

        <p class="mb-4">
            <a href="liste.php" class="btn btn-outline-secondary btn-sm">
                ← Retour à la liste
            </a>
        </p>
<?php if (!$equipement): ?>

    <div class="alert alert-danger">
                <h2>Erreur 404</h2>
                <p>Équipement introuvable ou identifiant invalide.</p>
            </div>

    <?php else: ?>

            
        <section class="mb-4">
            <div class="card">
                <div class="card-body">


                    <h2 class="card-title mb-0">
                        <?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?>
                        
                    </h2>

                    <span class="badge rounded-pill text-bg-success">
                        <p><?= e($equipement['etat']) ?></p>
                        
                    </span>


                    <p class="card-text">
                        <strong></strong> 
                    </p>

                    <!-- <p class="card-text">
                        <strong>Date d'achat :</strong> 2023
                    </p> -->
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">
                        Emprunter
                    </a>
                
                <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="mb-4">
            <h2 class="mb-3">Historique des prêts</h2>

            <ul class="list-group">

                <?php if (empty($prets)): ?>

                    <li class="list-group-item text-muted">
                        Aucun prêt enregistré pour cet équipement.
                    </li>

                <?php else: ?>

                    <?php foreach ($prets as $pret): ?>

                        <li class="list-group-item">

                            <strong>
                                <?= e($pret['emprunteur']) ?>
                            </strong>

                            · <?= e($pret['date_sortie']) ?>

                            → <?= e($pret['date_retour_prevue']) ?>

                            <br>

                            <strong>Retour effectif :</strong>

                            <?php if ($pret['date_retour_effective'] !== null): ?>

                                <?= e($pret['date_retour_effective']) ?>

                            <?php else: ?>

                                <span class="badge text-bg-warning">
                                    Non retourné
                                </span>

                            <?php endif; ?>

                        </li>

                    <?php endforeach; ?>

                <?php endif; ?>

            </ul>
        </section>

    <?php endif; ?>
    </main>

 <?php

    require __DIR__ . '/inc/footer.php';
?>