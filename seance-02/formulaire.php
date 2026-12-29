<?php require __DIR__ . '/inc/db.php'; 
     
     $pdo = connecter();
     $erreurs = [];

     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $emprunteur= trim($_POST['emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $date_sortie = trim($_POST['date_sortie'] ?? '');
        $date_retour = trim($_POST['date_retour_prevue'] ?? '');
        $equipementId = trim($_POST['equipement'] ?? '');
        $remarques = trim($_POST['remarques'] ?? '');
     
    if ($emprunteur === '') {
        $erreurs [] = "Le nom de l'emprunteur est obligatoire";
    }

    if ($email === '') {
        $erreurs[]= "L'adresse email est obligatoire";
    } elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide";
    }

    if ($date_sortie === ''){
        $erreurs[] = "Date de sortie obligatoire";
    }

    if($date_retour === ''){
        $erreurs[] = "Date de retour obligatoire";
    }

    if ($date_sortie !== '' && $date_retour !== '') {
        if ($date_sortie > $date_retour) {
            $erreurs [] = "La date de retour ne doit pas etre anterieure a la date de sortie";
        }
    }

    if ($equipementId === ''){
        $erreurs[] = "veuillez selectionner un equipement"; 
    }else {
        $sql = "SELECT id
            FROM equipements
            WHERE id = ?
            AND etat = 'Disponible'";

        $stmt = $pdo->prepare($sql);
        $stmt ->execute([$equipementId]); 

        if (!$stmt->fetch()) {
        $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
    }

    if (empty($erreurs)){
        try {
            $pdo -> beginTransaction();

            $sql = "UPDATE equipements SET etat = 'Prêté' WHERE id =?
            AND etat = 'Disponible'";

           $stmt = $pdo->prepare($sql);
           $stmt ->execute([$equipementId]); 

           if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            $erreurs[] = "Cet équipement n'est plus disponible.";
           }
        else{
        $sql = "INSERT INTO prets(equipement_id,emprunteur,email,date_sortie,date_retour_prevue,remarques)
            VALUES(?,?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
        $equipementId,
        $emprunteur,
        $email,
        $date_sortie,
        $date_retour,
        $remarques
    ]);
            $pdo->commit();
            header('Location: liste.php?succes=1');
        
        }
        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
    }
    }
    }

    

     }

    $equipementSelectionne = $_POST['equipement'] ?? $_GET['equipement'] ?? '';


    $sql = "SELECT id, reference, designation
        FROM equipements
        ORDER BY designation ASC";

     $stmt = $pdo->query($sql);
    $equipements = $stmt->fetchAll();

$titrePage = 'Nouveau prêt | Prêt de matériel';
$pageActive = 'nouveau-pret';

require __DIR__ . '/inc/header.php';    
?>


    <h2>Nouveau prêt</h2>
    <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    
    <form action="formulaire.php" method="post">
        
        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur" value= "<?= e($_POST['emprunteur'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" value= "<?= e($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
            <option value  ="">-- selectionne un equipement</option>

            <?php foreach ($equipements as $eq ): ?>
                <option 
                    value="<?= (int) $eq['id'] ?>"
                    <?= (string) $eq['id'] === (string) $equipementSelectionne ? 'selected' : '' ?>>
                        <?= e($eq['reference']) ?> -
                        <?= e($eq['designation']) ?>
                </option>
                
            <?php endforeach; ?>
                
                
            </select>
        </div>

        <div class="row">
            <div class="col-6 mb-3">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" value ="<?= e($_POST['date_sortie'] ?? '') ?>" required>
            </div>
            <div class="col-6 mb-3">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input type="date" class="form-control" id="date_retour" name="date_retour_prevue" value ="<?= e($_POST['date_retour_prevue'] ?? '') ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($_POST['remarques'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>

    </form>

<?php

require __DIR__ . '/inc/footer.php';
?>
