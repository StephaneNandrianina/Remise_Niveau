## 7. Compte rendu à déposer

Copiez le modèle ci-dessous dans un fichier `journal/seance-01/preparation-php.md` de votre dépôt public, complétez-le, puis faites un commit. Le numéro ETU est obligatoire.

```markdown
# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** |1851 |
| **Système** (Windows, macOS, Linux et version) |Windows |
| **Méthode d'installation** |manuellement à partir des binaire précompilés (zip VS16x64Non Threqd Safe de php.net)|
| **Durée de l'installation** |40min environ |

## Résultats des tests

**Test 1, `php -v` :**

C:\Windows\system32>php -v
PHP 8.3.38 (cli) (built: Dec 15 2026 23:47:13) (NTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies

**Test 2, extensions :**

(coller la sortie)

**Test 3, `php test.php` :**

D:\fianarana\M1\test-php>php test.php
PHP 8.3.38 fonctionne
SQLite OK : Aina

**Test 4, serveur intégré** (fonctionne : oui ou non) : Oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
|Le fichier "php.ini" n'est pas créer par défaut apres l'extraction du fichier d'installation | aucun fichier à part 'php.ini' n'est pas valable meme les fichiers nommé un peu identique |recréation du fichier de puis le terminal par "copy C:\php\php.ini-development C:\php\php.ini" |

## Usage de l'IA (si utilisée)

Prompt envoyé : C:\Windows\system32>php --ini
Configuration File (php.ini) Path:
Loaded Configuration File:         (none)
Scan for additional .ini files in: (none)
Additional .ini files parsed:      (none) , 
réponse retenue : création manuelle du fichier php.ini à l'aide de la commande "copy C:\php\php.ini-development C:\php\php.ini" , 
vérification effectuée : activation des extensions (extension_dir = "ext" et extension=pdo_sqlite). Puis le résultats : C:\Windows\system32>php --ini
Configuration File (php.ini) Path:
Loaded Configuration File:         C:\php\php.ini
Scan for additional .ini files in: (none)
Additional .ini files parsed:      (none)

C:\Windows\system32>php -m | findstr sqlite
pdo_sqlite
sqlite3
```
