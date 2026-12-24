<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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
    <header>
        <h1> <a class="navbar-brand" href="index.php">Prêt de matériel</a> </h1>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <div class="navbar-nav">
                        <a class="nav-link active " aria-current="page" href="index.php">Accueil</a>
                        <a class="nav-link" href="liste.php">Équipements</a>
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </div>
                </div>

            </div>
        </nav>
    </header>

    <main class="container my-5">
        <section class="mb-4">
            <h2>Équipements</h2>
            <div class="table-responsive"></div>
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
                                Aucun équipements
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
    <footer class="container my-4 text-center text-muted">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>