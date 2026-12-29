# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |1851 |
| **Nom et prénom** |RAMIANDRISOA Harimanana Nandrianina Stephane |
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 |partie 1:nuveau 1(completer les trous)"exécution de php init.php" |déclaration de foreign key dans la table prets | la declaration peut se faire dejâ a côté de la colonne concernée ou la fin de la création des colonnes d'une table  |
| | 2 |Partie 3 ,niveau 2: Conservatiion de la valeur du champ 'remarque' |La valeur saisie par l'utilisateur dans le champ ne peut pas être récupéree en cas d'erreur survenue | Il doit se faire a l'interieur du balise 'textarea', pas comme les autres champs   |
| | 3 |Partie 3 : En cas d'erreur : message d'alerte listant toutes les erreurs |Sans encore faire de test, toutes les erreurs sont listées pendant l'ouverture du formulaire | Le nom des champs doivent etre idenitquement récuperes sans faute dans la logique car avant ils ne correspondent pas. Par exemple : le nom dans le champ etait "date_retout_prevue et celui cencé recupéré" etait "date_retoutr"|
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence de comportement entre php init.php lancé une premiere fois et une seconde fois est : le premier lancement permet de vérifier la configuration et la consultation de de certains paramètre de SQLite et aussi l'application des clé etrangère . En revanche, le deuxieme lancement éxecute php init.php sans verifier les condtions annoncées précedemment.
Le rôle de PDO::ERRMODE_EXCEPTION est qu'en cas d'une erreur SQL il déclenche une exception
.sqlite n'est pas versionné car on l'a inclu dans .gitignore . En général ,il est déconseiller de versionné ce fichier surtout en production
**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : La difference entre `<?= ... ?>`= qui est le raccourci de echo, affiche une valeur  et `<?php echo ... ?>`= affiche une valeur.
(int) devant $eq['id'] : c'est une convertion en entier qui securise l'idnetifiant  pour eviter les espace,guillemet qui peuvent caser l'url 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Se qui se passe à l'actualisation (F5) après un enregistrement c'est qu'on est automatiquement redirigé vers la page liste avec un changement désormais de 'disponible' en 'prêté' . Sans redirection la différence se fait par le non redirection de page plus les valeurs  saisies par l'utilisateur reste préremplies et si on remarque la liste; l'équipement concerné change d'état

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Le nombre de lignes qui étaient identiques entre les pages avant factorisation etait 33 lignes (header+footer). La différence entre include et require est que include inclu un fichier globalement et continue les script sans précotion. Par contre require inclu un fichier php obligatoirement surtout au fonctionnement d'un script. 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |les champs(emprunteur,email,les 2 dates) doivent etre obligatoirement remplis | oui|
| E-mail invalide |L'adresse email n'est pas valide |oui |
| Retour antérieur à la sortie |La date de retour ne doit pas etre anterieure a la date de sortie | oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié |on constate que le  prêt est bien enregistre suivis de la liste d'etat de l'equipement modifié de 'diponible' a prêté  | oui|
| Actualisation (F5) après enregistrement |redirection vers la page liste et état de l'équipement mis à jour en 'prêté' | oui|
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |L'équipement déjà prêté ne peut plus être renouvellement emprunté avec le message 'L'équipement sélectionné n'est pas disponible.En appyant sur F12 pour le test et changer temporairement la valeur d'un equipement déjà prete en disponible' | oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements
        WHERE designation LIKE '%" . $q . "%'
        ORDER BY reference";

$equipements = $pdo->query($sql)->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : valeur saisi : ordi . Résultat : Ordinateur portable
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : retourne toutes les équipements sans condition ;Affiche toute les équipements ; voici l'explication : il y a une grande difference entre la concatenation directe et l'utilisation de requête préparée   
- **Correction appliquée** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':q' => '%' . $q . '%'
]);

- **Résultat après correction** : Aucun résultat n'est apparus et retour du message 'Aucun équipements trouvé pour: ' OR '1'='1'

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?> `
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : un message sous forme de popup qui mentionne "localhost:8000 indique XSS" s'ouvre avant d'afficher les détails du prêt
- **Explication** : On constate probablement que les données affichées directements sans sécurité peuvent facilement atteindre des injections qui fragilisent l'application
- **Correction appliquée et résultat** : remise de l'echappement 'e' pour chaque donnée affichée ; notamment `<?= e($pret['emprunteur']) ?>`. Retrait permanent du popup qui mentionnait d'XSS et redirection normale vers la page detail

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 ; niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 35min, j'ai pas utiliser les fonctions existantes de transaction mais simplement depuis un une requête sql (UPDATE equipements
        SET etat = 'Prêté'
        WHERE id = ?
        AND etat = 'Disponible'";) .Cela suffit pour modifier l'état d'un équipement
- **Prompt envoyé** : Pour effectuer une transaction par exemple avec un etat d'un prêt par exemple(disponible et prêté); quel est l'approche plus probable â suivre ? Ne donne pas de code mais explique le moi brièvement
- **Réponse retenue** (résumé) :utilisation des fonction qui existent  beginTransaction()	:Commence la transaction;
commit():Valide toutes les opérations;
rollBack()	Annule les opérations non validées
- **Réponse rejetée ou modifiée**, avec la raison : L'IA proposait un extrait d'exemple de code non conforme au projet
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) : la transaction ne remplace pas les requêtes préparées ni la vérification de disponibilité. Elle assure ces protections.



## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout d'une selection d'etat apres le champ de recherche d'equipement / recuperation des valeurs envoyees par le formulaire `$q = trim($_GET['q'] ?? ''); et $etat = trim($_GET['etat'] ?? '');`/ filtre par designation $sql = "SELECT * FROM equipements
        WHERE designation LIKE :q"; / initialisation de tableau de parametres / préparer puis executer la requête sql / enfin afficher les résultats
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : La recherche se limite sur la colonne designation et la selection d'etat / etat ecrit directment dans le hml ; en cas de changement de base des donnee il faudra egalement modifier le formulaire

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET : sert à lire et récupérer des données . POST : sert à envoyer des données pour modifier ; supprimer ou chercher . L'usage : Get recupere les noms envoye par le formulaire et post comme dans la fonctionnalite de la recherche

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée qu'une cincaténation car en general , la requête préparée est plus sécurisée

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Pour eviter que la valeur saisie et affichée soit considérée comme code HTML ; faille évitéé : injection sql  

**4. Pourquoi rediriger après un POST réussi ?**

> Parceque au cas ou l'utilisateur actualise la page , il se pourrait que les donnees soit envoyees une deuxieme fois inconsciemment

**5. Différence entre `include` et `require`**

> include : inclus les fichier php ou autres (qui ne persiste pas en cas d'utilisation mais peut importer en utilisant glibalement)  ; require inclus les fichiers obligatoirement et peut causer des erreurs dans un script encours si pas inclus precisement

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** : l'utilisation de requête préparees
- **Une notion encore floue** : A propos des transations dans une seuls requêtes surtout dans la syntaxe
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : liste.php ; 17->19
- **Part du travail assistée par l'IA** (estimation en %) : 50
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** : Est ce qu'on est cencé finir chaque chaque étape par le temps estimé ; car j'ai un peu de difficulté à travailler avec le temps par exemple (durré estiméé : 15min ; fini a peu pres 20 à 23 min)

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
