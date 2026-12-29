
<?php
$titrePage = $titrePage ?? 'Prêt de matériel';
$pageActive = $pageActive ?? '';

function classeActive(string $page, string $pageActive): string
{
    return $page === $pageActive ? 'active' : '';
}

function lienActif(string $page, string $pageActive): string
{
    return $page === $pageActive ? 'aria-current="page"' : '';
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <header>
        <h1>
            <a class="navbar-brand" href="index.php">
                Prêt de matériel
            </a>
        </h1>

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">

                <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <div class="navbar-nav">

                        <a class="nav-link <?= classeActive('accueil', $pageActive) ?>"
                            <?= lienActif('accueil', $pageActive) ?>
                            href="index.php">
                            Accueil
                        </a>

                        <a class="nav-link <?= classeActive('equipements', $pageActive) ?>"
                            <?= lienActif('equipements', $pageActive) ?>
                            href="liste.php">
                            Équipements
                        </a>

                        <a class="nav-link <?= classeActive('nouveau-pret', $pageActive) ?>"
                            <?= lienActif('nouveau-pret', $pageActive) ?>
                            href="formulaire.php">
                            Nouveau prêt
                        </a>

                    </div>
                </div>
            </div>
        </nav>
    </header>
