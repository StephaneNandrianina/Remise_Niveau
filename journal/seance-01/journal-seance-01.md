# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU1851 |
| **Nom et prénom** |RAMIANDRISOA Harimanana Nandrianina Stephane |
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** |https://github.com/StephaneNandrianina/Remise_Niveau.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---



## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:15 | 1 | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | 2 erreurs au validateur : `<th>` hors `<tr>` et `lang` manquant | Relu le message d'erreur ligne par ligne, corrigé en 5 min |
| | 2 |squelette liste.html,validateur W3C |impossible de se rendre dans le site pour voir correction car il y avait un message d'erreur cote serveur"503 Service Unavailable"  |Utilisation d'autre alternative (validateur HTML de FreeFormatter)|
|| 3 |Partie 3 · Niveau 2, semi-guidé : habiller avec Bootstrap(liste.html) |bouton de repli sur mobile  |resolu avec (navbar-toggler + collapse)  ,corrigé environ 25min |
| | 4 |formulaire.html(deux dates cote a cote) |j'ai utilise "col-md-6" qui persistait de ne pas fonctionner comme prevu |on l' a resolu en remplacant col-md-6 simplement avec "col-6";corriger environ 5min |
| | 5 |bootstrap de 'formulaire.html' |j'ai enfermé completement tout le formulaire par la class="row" |deplacement du class 'row' exterieur des balises des 2champs dates |
| | 6 | | | |


### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : on separe 'thead' a 'tbody' car thead rend l'entete du tableau plus different qu aux contenus dans le tableau (tbody), c'est a dire que les lecteurs peuvent distinguer automatiqument les titres et les donnees(contenu de chaque ligne) dans le tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La difference entre 'id' et 'name' est que l'id identifie precisement un element dans un code HTML c'est a dire qu'il est indispensable lorsqu on veut un element unique et precis . Par contre , name est le nom qu'on donee par exemple (dans un formulaire) afin qu on le recupere au serveur . 
-C'est plutot name qui servira a PHP 

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :La navigation se replie à 996pxl de large. La classe qui commande ce seuil est la class 'navbar-expand-lg '

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau é
- **Essai seul avant le prompt** (durée, résultat) : 16min, j'ai utilisé col-md-6 sur les deux date et ils se mettaient haut en bas mais pas cote à cote comme souhaité,  
- **Prompt envoyé** :j'ai employé col-md-6 ; ce qui a toujours rendu les 2 champs de dates en superpose. Pourtant l'objectif est de les mettre cote a cote ;quelle approche est le plus efficace? Ne me fournissez pas de code mais explique moi simplement l'approche choisis par rapport a ce que j'ai fais.
- **Réponse retenue** (résumé) : 1. Testez avec col-6 à la place de col-md-6 : remplacez temporairement col-md-6 par col-6 sur vos deux dates.
	• Si elles se mettent enfin côte à côte : votre code est bon, c'est simplement que la fenêtre de votre navigateur (ou son niveau de zoom) fait actuellement moins de 768px de large.
- **Réponse rejetée ou modifiée**, avec la raison : M'a proposé de bout de code prete à copier qui n'est pas demandé qui ne correspond memme pas au question posée
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : col-6 divise l'espace en deux sur tous les écranns . Tandis que col-md-6 met les elements de haut et en bas 


---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> nav : regroupe les liens de navigation dans un site
/footer: pour definir le pied de page d'un site / header : entete de page / 
section : délimite séparement chaque contenu dans une page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> On associe label et champ avec for et id car id est un identifiant unique dans la page qui pourrait etre reutilise. ils sont relies aux champs en tant que etiquettes dasn un formulaire. 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> effet de 'col-md-6' a 500px deplace les elements suivants automatiquement en bas . Et avec 900px, il place les elements horizontalement

**4. Différence entre `container` et `container-fluid`**

>container-fluid : couvre entierement la largeur de la page . Tandis que container : couvre une partie delimitée 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> la priorite se gagne par leur emplacement dans le head ; cela singifie que si l'un est declare en premier le second délcaré sera plus prioritaire 

**6. Intérêt et coût d'un framework CSS**

> interet : facile à retenir , pas besoin d une installation complexe , praticable depuis un navigateur
cout : gratuit , se familiariser au nom des classes et leur role  

---

## 7. Bilan

- **Une notion maintenant claire** : bouton de repli sur mobile en utilisant'collapse navbar-collapse" id="menu' qui recupere identifiant unique du bouton pour aciver le repli des liens de navigation
- **Une notion encore floue** : quelque notions et roles de quelques syntaxes de bootstrap 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :liste:html ; ligne 18
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
