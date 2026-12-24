<?php require __DIR__ . '/inc/db.php'; 

    
    $pdo = connecter();

    $equipementSelectionne = $_GET['equipement'] ?? '';


    $sql = "SELECT id, reference, designation
        FROM equipements
        ORDER BY designation ASC";

     $stmt = $pdo->query($sql);
    $equipements = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
</head>

<body>
    <h2>Nouveau prêt</h2>
    <form action="#" method="post">


        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="nom" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
            <option value  ="">-- selectionne un equipement</option>

            <?php foreach ($equipements as $eq ): ?>
                <option value="<?= (int) $eq['id'] ?>">
                    <?= (string) $eq['id'] === (string) $equipementSelectionne ? 'selected' : '' ?>
                        <?= e($eq['reference']) ?> -
                        <?= e($eq['designation']) ?>
                </option>
                
            <?php endforeach; ?>
                
                
            </select>
        </div>

        <div class="row">
            <div class="col-6 mb-3">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
            </div>
            <div class="col-6 mb-3">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input type="date" class="form-control" id="date_retour" name="date_retour" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" class="form-control" name="remarques" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>

    </form>


    <footer class="container my-4 text-center text-muted">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>