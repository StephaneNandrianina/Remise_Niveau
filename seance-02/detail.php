<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = $_GET['id'] ?? '';

$equipement = null;

if ($id !== null && ctype_digit((string) $id)) {
    $sql = "
        SELECT
            e.id,
            e.reference,
            e.designation,
            e.etat,
            p.emprunteur,
            p.date_sortie,
            p.date_retour_prevue
        FROM equipements e
        LEFT JOIN prets p ON p.equipement_id = e.id
        WHERE e.id = ?
        ORDER BY p.date_sortie DESC
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $equipement = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail | Prêt de matériel</title>
</head>

<body>

    <header>
        <h1>
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        </h1>

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <div class="navbar-nav">
                        <a class="nav-link" href="index.php">Accueil</a>
                        <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">

        <p class="mb-4">
            <a href="liste.php" class="btn btn-outline-secondary btn-sm">
                ← Retour à la liste
            </a>
        </p>

        <section class="mb-4">
            <div class="card">
                <div class="card-body">


                    <h2 class="card-title mb-0">
                        <?= e($equipement['designation']) ?>
                        
                    </h2>

                    <span class="badge rounded-pill text-bg-success">
                        <p><?= e($equipement['etat']) ?></p>
                        
                    </span>


                    <p class="card-text">
                        <strong>Emplacement :</strong> Salle B12
                    </p>

                    <!-- <p class="card-text">
                        <strong>Date d'achat :</strong> 2023
                    </p> -->

                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">
                        Emprunter
                    </a>

                </div>
            </div>
        </section>

        <section class="mb-4">
            <h2 class="mb-3">Historique des prêts</h2>

            <ul class="list-group">
                <li class="list-group-item">
                    <?= e($equipement['emprunteur']) ?> . <?= e($equipement['date_sortie']) ?> -> <?= e($equipement['date_retour_prevue'])?>
                    
                </li>

                
            </ul>
        </section>

    </main>

    <footer class="container my-4 text-center text-muted">
        <p>© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>