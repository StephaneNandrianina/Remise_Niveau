<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$q = trim($_GET['q'] ?? '');
$etat = trim($_GET['etat'] ?? '');

$sql = "SELECT * FROM equipements
        WHERE designation LIKE :q";


$params = [
    ':q' => '%' . $q . '%'
];

if ($etat !== '') {
    $sql .= " AND etat = :etat";
    $params[':etat'] = $etat;
}

$sql .= " ORDER BY reference";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$equipements = $stmt->fetchAll();


$titrePage = 'Équipements | Prêt de matériel';
$pageActive = 'equipements';

require __DIR__ . '/inc/header.php';
?>



<main class="container my-5">
        <section class="col-md-4">
            <h2>Équipements</h2>

            <form action="liste.php" method="GET" class="mb-4">
    <div class = "row g-2">
        <div class col-md-6>
            <input type="search" name="q" class="form-control" placeholder="Rechercher un équipement..."
                value="<?= e($q) ?>"
            >
        </div>

        <div class="col-md-4">
            <select name="etat" class="form-select">
                <option value="">Tous les états</option>

                <option value="Disponible"
                    <?= $etat === 'Disponible' ? 'selected' : '' ?>>
                    Disponible
                </option>

                <option value="Prêté"
                    <?= $etat === 'Prêté' ? 'selected' : '' ?>>
                    Prêté
                </option>

                <option value="En panne"
                    <?= $etat === 'En panne' ? 'selected' : '' ?>>
                    En panne
                </option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>
        </div>
        <div class="mt-2">
            <a href="liste.php" class="btn btn-outline-secondary">
                Réinitialiser
            </a>
        </div>    
    </div>
</form>

            <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($equipements)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted" >
                                Aucun équipements trouvé pour:
                                <?= e($q) ?>
                            </td>
                        </tr>
                    <?php else: ?>  

                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td>
                                <?php if ($eq['etat'] === 'Disponible'): ?>
                                    <span class="badge rounded-pill text-bg-success">
                                        <?= e($eq['etat']) ?>
                                    </span>

                                <?php elseif ($eq['etat'] === 'Prêté'): ?>
                                    <span class="badge rounded-pill text-bg-warning">
                                        <?= e($eq['etat']) ?>
                                    </span>
                                 
                                <?php elseif($eq['etat'] ==='En panne'): ?>
                                    <span class="badge rounded-pill text-bg-danger">
                                        <?= e($eq['etat']) ?>
                                    </span>    
                                    
                              <?php endif?>      
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>


                    <?php endforeach; ?>
                <?php endif?>
                                 <!-- à ajouter : 3 autres équipements -->
                </tbody>
            </table>
            </div>
        </section>
    </main>
<?php

    require __DIR__ . '/inc/footer.php';
?>