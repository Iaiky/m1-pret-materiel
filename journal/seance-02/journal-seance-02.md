# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU005829 |
| **Nom et prénom** | RAKOTOARINIVO Iaikitiana Jean|
| **Date** | 24/12/2026|
| **Durée réelle** | 5 heures|
| **Dépôt public** | https://github.com/Iaiky/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | seance-02 ajout tag |
| **Système et version de PHP** | PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:00| 1 | remplir les requêtes dans schema.sql, connecter avec la base avec pdo dans db.php, executer les requêtes dans init.php | n'arrive pas à remplir les trous dans db.php et init.php | demander l'explication du bout de code et comprendre l'utilisation des valeurs choisis(ex pourquoi FETCH_ASSOC et ERRMODE__EXCEPTION), (fetch, fetchcolumn, fetchAll, execute) |
| 21:50 | 2 | rendre dynamique les valeurs dans le tableau de la page, connecter avec la bd tout en haut avec require l'inclusion de db.php puis connecter() et l'execution de la requête qu'on a mis dans $equipements, utiliser las valeurs avec l'échapement e(), ajout des conditions pour l'affichage si vie, et condition pour les couleurs des pastilles | je me souviens pas de "query" qui permettait d'executer la requête |j'ai regardé dans le fichier init.php |
| 22:19 | 3 | ajout de server en haut qui prend les valeurs de $_POST grace aux nomd des champs et si methode du form est post, on connect avec la base grace à include de db.php, on prend depuis la base la liste des équipements disponible et on les affiches comme choix dans les options select, avec get on prend les params du lien et on met la condition pour afficher selected dans l'option pour qu'il soit préselectionné, ajout des conditions côtés server pour les validations des champs qui ont besoins de format ou de valeurs précis et dans le cas contraire mettre dans un $erreur[], afficher $erreurs[] en haut du formulaire pour afficher les problèmes de remplissage du champ, si valide insertion de la ligne dans la base de donnée de prets ET changer l'etat de l'équipement en Prêté dans la table équipement tout ça dans une transaction et les requêtes sont préparés en utilisant pdo->prepare() et pdo->execute(), les affichages des valeurs est échapé grace à l'utilisation de la fonction e() dans bd.php, redirection vers detail.phpaprès enregistrement |utiliser la reference comme value dans <option> au lieu de id, les conditions pour les 2 dates je me suis trompé de signe, la vérification de in_array() pour voir les disponibles je me suis trompé aussi en oubliant ! au début, petit faute d'orthographe dans le sql | ajouter une requête de plus pour avoir l'id de l'équipement selon la referance, corriger les conditions nécessaires ainsi que les fautes de syntaxe |
|23:00| 4 |id dans url, afficher les données de l'équipement et l historique des prêts, bouton qui si disponible, tout est préparée et exhapper | | |
|19:00| 5 |créer header et footer, rendre dynamique les titres et les nav actives | | |
|22:00 | 6 | tester injection sql| n'a apas pu produire d'erreur avec or 1 = 1 car j'ai utiliser like '%%' peut être | j'ai utilisé une autre exemple pour l'injection sql : %" OR 1 = 1 OR DESIGNATION like "% |
| 24:00| 7 | afficher bouton date retour enregistrement, créer la page de saisie de la date, sur enregistrement remplir valuer date retour effective et changer statut | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :la première fois il y a création du fichier pret.sqlite la seconde non, c'est çà cause de la condition "if (!is_dir(dirname(DB_FILE)))" qui créer un fichier que lorsque l'emplacement ne contient pas le fichier.  PDO::ERRMODE_EXCEPTION renvoie les erreurs avec une exception qu'on peut prendre avec try{} catch. sqlite n'est pas versionné car il est exclu grace à la ligne dans 'gitignore data/*.sqlite'

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :<?= ... ?> est le même chose que <?php echo ... ?> , les versions récentes de php peut utiliser le premier. On met int (int) pour mettre en integer la valeur dans $eq['id'] pour être sûr

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : après un enregistrement on est redirigé vers la page liste.php et on voit que le statut est changé en prêté pour l'équipement. Sans redirection l'etat de l'équipement aurait quand même changé en 'prêté', mais avec f5 on nous demande de renvoyer le formulaire.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : avec include le code fonctionne toujours, et avec require il affiche une erreur et le code s'arrête. Include est disposable mais require est nécessaire pour le fonctionnement du code.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Veuillez renseigner ce champ |oui|
| E-mail invalide | Veuillez inclure @ dans l'adresse email. il manque un symbole "@" dans "champ saisi" |oui|
| Retour antérieur à la sortie |afficher l'erreur en bas du formulaire : "La date de retour ne peut pas être antérieure à la date de sortie |oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié |l'etat dans la liste est devenu prêté, aucune erreur |oui|
| Actualisation (F5) après enregistrement |la page liste.php ne change pas |je ne sais pas|
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |oui l'etat a changé en "Prêté"|oui|

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $equipements = $pdo->query('SELECT * FROM equipements where DESIGNATION like "%'.$recherche.'%"')->fetchAll(); 
- **Recherche normale** (valeur saisie et résultat) : Caméra et http://localhost:8000/liste.php?q=Cam%C3%A9ra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : j'ai utilisé %" OR 1 = 1 OR DESIGNATION like "% pour le bug, http://localhost:8000/liste.php?q=%25%22+OR+1+%3D+1+OR+DESIGNATION+like+%22%25 , tous les équipements sont affichés, on peut remplisr la requête sql de requête sql(conditionet tout) depuis la barre de recherche.
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare('SELECT * FROM equipements where DESIGNATION like ? '); $stmt->execute(['%'.$recherche.'%']);$equipements = $stmt->fetchAll();
- **Résultat après correction** : on ne voit plus tous les équipements affichés, alors qu'avant on les avait tous.

### Expérience B : faille XSS

- **Ligne de code sans échappement** :<?= $pret['emprunteur']." . " .e(date('d/m', strtotime($pret['date_sortie']))). " → ".e(date('d/m', strtotime($pret['date_retour_prevue']))) ?> 
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : une alert avec titre XSS s'est affichélors de l'affichage de la page detail.php
- **Explication** : la valeur ajouté dans le champ nom est un script executable qui s'execute lorsqu'on affiche le nom sans échappement dans la page
- **Correction appliquée et résultat** : ajouter la fonction d'echapement e() déclaré dans bd.php lors de l'affichage des valeurs saisies

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1
- **Essai seul avant le prompt** (durée, résultat) : 10mn
- **Prompt envoyé** :dans sql, create table, créer une colonne qui est idTable prend le id d'une autre table , la syntaxe qui les relie
- **Réponse retenue** (résumé) : explication de foreign_key, clé étrangère et la contrainte
- **Réponse rejetée ou modifiée**, avec la raison : rejeté car je voulais juste savoir la partie manquant
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) : on peut lier les tables avec foreign key, puis ajouter un constraine pour plus de sécurité

### Échange n° 2

- **Partie / niveau** :1
- **Essai seul avant le prompt** :3mn
- **Prompt envoyé** :CREATE TABLE Produit (idProduit INT PRIMARY KEY AUTO_INCREMENT,idCategorie INT not null ___ Categories(idCategorie),et ce qui manque ___
- **Réponse retenue** : REFERENCES est ce que je cherchais qui permettait aussi de relier 2 tables
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : 
- **Apprentissage** : on utilise reference pour relier les 2 tables

### Échange n° 3

- **Partie / niveau** :1.3
- **Essai seul avant le prompt** (durée, résultat) : 5mn
- **Prompt envoyé** : if (!is_dir(dirname(DB_FILE))) { mkdir(dirname(DB_FILE), 0777, true);} explique moi la ligne stp
- **Réponse retenue** (résumé) : elle permet de créer le dossier si elle n'est pas dans le chemin designé
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation php
- **Apprentissage** (une phrase, avec vos mots) : le bout de code veut dire de vérifier si le fichier existe et de le créer si il n'y est pas, sinon on continue

### Échange n° 4

- **Partie / niveau** :1.3
- **Essai seul avant le prompt** : 10mn
- **Prompt envoyé** :Uncaught PDOException: could not find driver in C:\Users\Admin\Downloads\ITU\Harmonisation_competences\m1-pret-materiel\seance-02\inc\db.php:5
- **Réponse retenue** : pdo ne peut pas communiquer avec sqlite car le pilote correspond n'était pas décoché dans php --ini
- **Réponse rejetée ou modifiée** : rejetée
- **Vérification effectuée** :
- **Apprentissage** : enf ait je ne savais pas qu'il falllait remplir les trous, je pensais qu'ils faisaient parti du code à ce moment là

### Échange n° 5

- **Partie / niveau** :1.3
- **Essai seul avant le prompt** (durée, résultat) : 10mn
- **Prompt envoyé** :qu'est ce qui manque et tu m'explique stp function connecter(): PDO{    $pdo = new PDO('___:' . DB_FILE);    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::___);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::___);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}
- **Réponse retenue** (résumé) : il manquait 3 éléments, 'sqlite''ERRMODE_EXCEPTION''FETCH_ASSOC' 
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation php
- **Apprentissage** (une phrase, avec vos mots) : il fallait remplir ce qui manquait, ssqlite pour monter le pilote utilisé, PDO::ERRMODE_EXCEPTION pour la manière dont on gère les erreurs et que ici on pourra récupérer les erreurs avec try catch, PDO::FETCH_ASSOC pour la mabière dont les résultats des requêtes sql seront récupérés

### Échange n° 6

- **Partie / niveau** : 2
- **Essai seul avant le prompt** : 10mn
- **Prompt envoyé** :Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 no such table: equipements in C:\Users\Admin\Downloads\ITU\Harmonisation_competences\m1-pret-materiel\seance-02\init.php:11
- **Réponse retenue** : la table n'existe pas, le créer avant de l'utiliser
- **Réponse rejetée ou modifiée** : rejetée, ce n'est pas la solution attendue
- **Vérification effectuée** :sur le navigateur encore erreur
- **Apprentissage** : on ne peut pas utiliser une table qui n'est pas créée

### Échange n° 7

- **Partie / niveau** :2
- **Essai seul avant le prompt** : 3mn
- **Prompt envoyé** :$pdo->prepare(file_get_contents(__DIR__ . '/schema.sql')); y a t il une erreur ici?
- **Réponse retenue** : non mais peut être sur la ùanière dont je l'utilise 
- **Réponse rejetée ou modifiée** : non, c'est vrai
- **Vérification effectuée** : sur les requêtes effectuées
- **Apprentissage** : prepare() ne suffit pas, il faut executer surtour si il ya plusieurs requêtssql à executer

### Échange n° 8

- **Partie / niveau** : 2
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** :$nb = $pdo->query('SELECT reference FROM equipements')->execute();echo " $nb ";j'ai toujours 1 comme réponse
- **Réponse retenue** :execute return un booléen mais pas le nombre d'équipement
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : dans la console on abien la valeur recherchée
- **Apprentissage** : il fallait utiliser fetchColumn() pour avoir le nombre de la table. Car on a fetchColumn pour une colonne, fetchAll pour plusieurs colonnes et lignes, et fetch pour plusieurs colonnes 

### Échange n° 9

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 15mn
- **Prompt envoyé** :php if case syntaxe
- **Réponse retenue** : on peut utiliser match pour un switch case
- **Réponse rejetée ou modifiée** :oui, car je voulais connaitre la syntaxe
- **Vérification effectuée** :
- **Apprentissage** : on peut utiliser switch ($v) {case'v;break; case'v2'...} et aussi  $resultat = match ($variable) { 'valeur1' => 'Cas 1',...); PHP8 +

### Échange n° 10

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 10mn
- **Prompt envoyé** :La même page affiche le formulaire (requête GET) et traite l'envoi (requête POST) , qu'est ce que ça veut vraiment dire?
- **Réponse retenue** :action ="" pour dire rester sur la même page, et pour post on le prend depuis serveur avec if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom']; le mettre en haut du html comme ça dans la m^me page
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : dans le navigateur
- **Apprentissage** : on peut prendre les valeurs de post grace aux attributs name des champs, et on peut traiter les données, pour get on le reçoit depuis le lien en haut comme params

### Échange n° 11

- **Partie / niveau** :3
- **Essai seul avant le prompt** :10mn
- **Prompt envoyé** :prendre params en haut pour l'affichage dans la page comment?
- **Réponse retenue** : avec $_GET, on peut prendre les params dans le lien 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : sur le navigateur
- **Apprentissage** : avec $_GET on peut prendre des params depuis l'url, et avec post on peut aussi si ils viennet d'un formulaire

### Échange n° 12

- **Partie / niveau** :3
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** :comment c'est  un option préselectionné dans select
- **Réponse retenue** : on ajoute l'attribut selected
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : sur navigateur
- **Apprentissage** : on peut préselectionner une option avec selected

### Échange n° 13

- **Partie / niveau** :3
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :où est ce qu'on met Validation côté serveur : nom obligatoire, e-mail valide, deux dates obligatoires, retour prévu non antérieur à la sortie, équipement réellement disponible ?
- **Réponse retenue** : après avoir pris les valeurs du formulaire puis on ajoute les conditions avec if else 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : sur navigateur
- **Apprentissage** : après avoir pris les valeurs du formulaire, après on peut utiliser les valeurs en ajoutant des conditions et mettre une réponse pour chque et les mettre dans $erreurs et l'affiocher

### Échange n° 14

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** :$equipementsDispo['reference'] contient les dicponibles et $equipement contient celui du formulaire, savoir si $equipement dans $equipementsDispo['reference']
- **Réponse retenue** : on peut utiliser in_array() pour vérifier si existe dans le tableau
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : dans le navigateur
- **Apprentissage** : on peut utiliser in_array() pour pouvoir vérifier l'existence d'une valeur dans un array, si il est dedans , pour faire les erreuers c'est utile

### Échange n° 15

- **Partie / niveau** :3
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :En cas d'erreur : message d'alerte listant toutes les erreurs, et les valeurs saisies sont conservées dans le formulaire
- **Réponse retenue** :ce la signifie de mettre l'ensemble des erreurs en haut du formulaire et réafficher les valeurs déja saisis pour éviter qu'ils le refassent
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :sur le navigateur
- **Apprentissage** : on initiallise les valeurs des champs par null, cela permet de les conserver après qu'il ya ait une valeur envoyés, puis le placement de l'affichage c'est juste en haut du formulaire et afficher si $erreur n'est pas vide

### Échange n° 16

- **Partie / niveau** :3
- **Essai seul avant le prompt** : 10mn
- **Prompt envoyé** :Si tout est valide : enregistrement du prêt **et** passage de l'équipement à l'état « Prêté », en une seule transaction , on a dans $equipement = $_POST['equipement']; la reference mais pas l'idequipement donc comment on fait? exemple de insert: INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES
    (1, 'Rakoto', 'rakoto@example.com', '2026-11-12', '2026-11-14', '2026-11-14', NULL)
- **Réponse retenue** : il faut récupérer l'id depuis la référence d'abord puis le mettre dans l'insert
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : dans le navigateur
- **Apprentissage** : on peut peut fetch la valeur du id avec la reference d'abord, puis l'utiliser dans les requêtes d'après

### Échange n° 17

- **Partie / niveau** :3
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** :Requêtes SQL préparées pour toute valeur venant du formulaire
- **Réponse retenue** : ils doivent passer par prepare() d'abord 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : dans le navigateur
- **Apprentissage** : il faut passer par prepare() surtout si il y a une variable dans la requête sql pour éviter les injections sql

### Échange n° 18

- **Partie / niveau** :3
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** :comment lire le fichier php?
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 19

- **Partie / niveau** :3
- **Essai seul avant le prompt** :2mn
- **Prompt envoyé** :le voir sur navigateur
- **Réponse retenue** :afficher le fichier php depuis le navigateur php -S localhost:8000
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :sur le navigateur
- **Apprentissage** :on peut afficher les pages php depuis localhost:8000 et il faut démarrer le server

### Échange n° 20

- **Partie / niveau** :3
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :if ($date_sortie !== '' || $date_retour ==! '') {  if (date_sortie > date_retour) { $erreurs[] = "Les deux dates sont obligatoires.";  } } erreur?
- **Réponse retenue** : tu as des erreurs de syntaxe puis l'a corrigé
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : sur le navigateur
- **Apprentissage** : j'ai eu un problème de logique et de syntaxe à la fois, faire attention

### Échange n° 21

- **Partie / niveau** :3
- **Essai seul avant le prompt** :10mn
- **Prompt envoyé** :if (!in_array($equipement, $equipementsDispo['reference'])) { $erreurs[] = "Cet équipement n'est pas disponible."; }
Uncaught TypeError: in_array(): Argument #2 ($haystack) must be of type array, null given
- **Réponse retenue** :L'erreur signifie que $equipementsDispo['reference'] vaut null au lieu d'être un tableau.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :sur l'affichage
- **Apprentissage** : le problème était l'utilisation des fetch, fetchColumn(), fetchAll(), ilk faut bien les distinguer

### Échange n° 22

- **Partie / niveau** :
- **Essai seul avant le prompt** :10mn
- **Prompt envoyé** :<?php foreach($equipementsDispo as $eq):  ?>
                  <option value="<?php $eq['id'] == $equipementSelectionne ? $eq['reference']." selected" : $eq['reference'] ?>"><?= $eq['designation'] ?></option>
                <?php endforeach; ?>
- **Réponse retenue** : Tu utilises <?php ?> au lieu de <?= ?> pour afficher le résultat.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : sur le navigateur
- **Apprentissage** : soit <?= soit utiliser echo dedans pour afficher les valeurs >

### Échange n° 23

- **Partie / niveau** :3
- **Essai seul avant le prompt** :2mn
- **Prompt envoyé** :justement je veux utiliser reference
- **Réponse retenue** :- value contient la référence de l'équipement.
- On compare la référence avec $equipementSelectionne.
- Si elles sont identiques, PHP ajoute l'attribut selected.
- **Réponse rejetée ou modifiée** : donné un code à utiliser
- **Vérification effectuée** :
- **Apprentissage** : ajouter la condition pour l'affichage de selected

### Échange n° 24

- **Partie / niveau** :3
- **Essai seul avant le prompt** :10mn
- **Prompt envoyé** :les dates date_sortie, date_retour_prevue, date_retour_effective est de la forme '2026-11-12', '2026-11-14', '2026-11-14', j'au une erreur donc c'est peutêtre à cause de ça
- **Réponse retenue** :le format est bon et ce n'est pas la source du problème
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :Le format '2026-11-12' est tout à fait correct pour une colonne SQL de type DATE

### Échange n° 25

- **Partie / niveau** :3
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :ils sont déclarés en text not null dans la base
- **Réponse retenue** : peut être un problème
- **Réponse rejetée ou modifiée** :rejetée
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 26

- **Partie / niveau** :3
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :mettre en format dd-mm e($pret['date_sortie'])
- **Réponse retenue** : utiliser strtotime()
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :sur navigateur
- **Apprentissage** :<?= date('d-m', strtotime($pret['date_sortie'])) ?>

### Échange n° 27

- **Partie / niveau** : 5
- **Essai seul avant le prompt** :3mn
- **Prompt envoyé** :factoriser un fichier dans php, comment on procède?
- **Réponse retenue** : include et require
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : dans php
- **Apprentissage** : include pour des codes qui peut être disposable et require pour les codes vraiments nécessaires qui peut planter le code

### Échange n° 28

- **Partie / niveau** :5
- **Essai seul avant le prompt** :3mn
- **Prompt envoyé** :différence entre include require require_once include_once
- **Réponse retenue** : avec once on les execute qu'une foiset vérifier si déja inclus donc une fois executé
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :avec once , ils vérifient si pas déja executé et donc ne l'execute qu'une fois

### Échange n° 29

- **Partie / niveau** :5
- **Essai seul avant le prompt** :10mn
- **Prompt envoyé** :rendre dynamique le titre de la page ainsi que l'ajout de 'active' dans la classe du navigation quand on est sur la page, comment on procède?
- **Réponse retenue** : ajouter 2 variables en haut que l'on utilisera pour les définir
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :sur le navigateur
- **Apprentissage** :ajout de $activepage et $titrepage, en haut de header, puis mettre les vérifications pour active dans nav et afficher les titres dans head en se réferrant de ces 2 variables

### Échange n° 30

- **Partie / niveau** :5
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :header('Location: /detail.php?id='$equipementId); c'est quoi l'erreur?
- **Réponse retenue** : erreur dans la concaténation
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : ajout de . pour la concaténation dans header('')

### Échange n° 31

- **Partie / niveau** :7
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :comment envoyer un dans un form en method get et prendre cette valeur dans la page dans liste.php?q=  par exemple
- **Réponse retenue** :avec methode get, on ajoute des paramètres dans le lien de action du form
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :on utilise methode get pour mettre des params dans le lien, et le lien est dans action du formulaire

### Échange n° 31

- **Partie / niveau** :7
- **Essai seul avant le prompt** :5mn
- **Prompt envoyé** :utiliser like %?% dans pdo->prepare
- **Réponse retenue** : mettre les %% dans les valeurs passés à execute()
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :on met les %% dans execute('%'.$recherche'%') par exemple

### Échange n° 32

- **Partie / niveau** : 7
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** :vérifier si date aujourd'hui entre date_sortie et date_retour_prévue pour savoir si c'est encore en cours
- **Réponse retenue** :$dateAujourdhui = date('Y-m-d');
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : on utilise $dateAujourdhui = date('Y-m-d'); pour avoir la date d'aujourd'hui


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : ajout du bouton enregistrer le retour si equipenet etat prêté et date_retour_effective du pret vide, ajout de la page retour.php sur lequel on saisit la date_retour_effective, on prend l'id depuis le lien, on prend l'equipement et le dernier pret depuis cet id, on prepare puis execute dans une transaction les 2 updates des 2 tables, retour vers liste.php avec etat changé
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Get prend les valeurs depuis l'url et post prend les valeurs renvoyés par method post du formulaire. Get pour avoir l'id afin de fetch les données depuis la base et préselectionner les champs, post on l'utilise dans le server mors des vérifications et des insert update des tables.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Requête préparée pour éviter les injections sql, qui permet de pouvoir executer un sql autre que que toi tu fais depuis le champ

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Injection XSS est la faille évitée, htmlspecialchars réecrit les valeurs pour avoir du html pur.

**4. Pourquoi rediriger après un POST réussi ?**

> pour voir les résultats de l'enregistrement de la page et aussi pour éviter de renvoyer la requête.

**5. Différence entre `include` et `require`**

> include est disposable, ce qui veut dire que si il ya une erreur dedans le code marche quand m^me qmors que require est vitale et si ce qu'il y a dans require plante le programme plante aussi

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** : l'utilisation de get et de post dans les formulaire, include et require.
- **Une notion encore floue** : l'organisation des fichiers pour être optimale, l'utilsiation des fetchcolumn, fetchAll, fetch. pourquoi fetch_assoc mais pas autre
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. je me souviens pas toujours des syntaxes
  2. je me perds dans les fetch des données fetchColumn, fetchAll, fetch
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
