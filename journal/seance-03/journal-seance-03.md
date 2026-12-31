# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU005829 |
| **Nom et prénom** | RAKOTOARINIVO Iaikitiana Jean |
| **Date** | 27/12/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/Iaiky/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | remplir dernier commit |
| **Système et version de PHP** | PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☒ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
-je me souviens pas toujours des syntaxes
-je me perds dans les fetch des données fetchColumn, fetchAll, fetch
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:30 | 1 | remplir index.php en le mettant dans public, voir les résultats en visitant les différents liens, remplir helpres.php avec la fonction chemin_courant() qui prend le chemin de la page actuelle, créer les constantes RACINE DB_FILE, NOM_APPLICATION dans config.php, et déplacer db.php vers/src en la modifiant avec une connexion ouverte qu'une seule fois par requête en ajoutant la condition nécessaire avec static $pdo dans la fonction | il faut apprendre plusieurs syntaxes et nouvelles fonctions et nouvelles déclarations et surtout des étapes à suivre et à comprendre | la structure est un peu la même pour les point d'entrée unique doonc on comprend , il faut juste se familiariser et comprendre. |
| 19;26 | 2 | inclure dans index.php mes fichiers nécessaires, configurer le chemin et methode pour chaque page, utiliser repartir() | oublier d'inclure tous les fichiers, méthodes non définies | inclure tous les fichiers et définir aussi erreur() |
| 21:00| 3 | créer et définir les fonctions dans helpers.php, créer et définir les fonctions dans actions.php pour les pages, remplir layout avec les headers et footer et utiliser extract, ob_start et ob_get_clean, s'assurer que tous marche, afficher les erreurs  | remplir les fonctions dans helpers et le formulaire post dans actions | trouver des exemples les fonctions dans helpers et comprendre l'affichage des erreurs |
| 22:00 | 4 |tester les requêtes et remplir le journal avec les réponses reçus | get /index.php, je ne sais pas si c'est la réponse trovoulueuvée | |
| 22:20| 5 |arrêter le server, déplacer pret.sqllite dans public, adapter db_file, remettre le server, tester les urls et remplir le journal | plusierus erreur 404 du coup je me demande si c'est l'erreur que je dois avoir | |
| 22:50| 6 |créer la fonction motif_route qui change en expression régulière un string, utiliser dans rediriger() motif_route(), prendre les paramètres du chemin et après l'associer avec $action, changer les routes en ['GET', '/', 'action_accueil'] | je n'avais pas compreis ce qu'il fallait faire, et une erreur sur une route qui pouvait avoir un paramètre et pas | mettre 2 routes un avec et autre sans params, essayer de comprendre le pourquoi et comment le faire |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : pour rtrim(), si on n'ajoute pas de 2e paramètres cela enlève les espaces blanc à la fin, mais en ajoutant un 2e paramètre ex('/'), le '/' à la fin s'enlève.  public est passée racine du serveur grâce à la commande -t dans la commande.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : il permet de mettre les éléments d'un tableau comme arguments indiciduels d'une fonction. il faut distinguer pour savoir quelle est l'erreur pointé dans la fonction. Il faut convertir car les elements récuperés par preg_match() sont des chaînes de caractères

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier, index.php. le header et le footer dans layout. 

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | page d'accueil | oui |
| `GET /equipements/` | liste des équipements | oui |
| `GET /equipements/3?q=x` | Erreur 404 | oui |
| `GET /equipements/999` | Erreur 404 | oui |
| `GET /equipements/abc` | Erreur 404 | oui |
| `POST /equipements` | Erreur 405 | oui |
| `GET /prets/3/retour` | la page de remplissage de la date retourEffactive | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | page liste avec equipement devenu disponible | oui |
| `GET /index.php` | Erreur 404 | oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : on me propose de télécharger pret.sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :Erreur 404, erreur 404, Erreur 404
- **Explication du risque** : dans public on peut les fichiers et on peut télécharger la base 
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :15mn
- **Prompt envoyé** : rempli les trous puis explique moi la fonction stp 
<?php
function chemin_courant(): string
{
    $chemin = ___($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : ___($chemin, '/');
}
- **Réponse retenue (résumé)** : parse_url et rtrim, la fonction permet de prendre le lien courant, utilisé en ce moment
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : documentation
- **Apprentissage (une phrase, avec vos mots)** : parse_url pemrmet de prendre une partie précise de l'url, ici c'est PHP_URL_PATH, on récupère le chemin sans paramètre get et ?; c'est une condition raccourcie pour dire on utilise / par déffaut si false; rtrim() permet d'enlever les espaces, et avec paramètres en enlève les caractères indiqués à la fin de la chaine

### Échange n° 2

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** : exemple de déclaration de constante `RACINE`, `DB_FILE` et `NOM_APPLICATION`
- **Réponse retenue (résumé)** : utilisation de define() 
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : documentation
- **Apprentissage (une phrase, avec vos mots)** : on peut utiliser define() pour déckarer une constante

### Échange n° 3

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :3mn
- **Prompt envoyé** : const RACINE = dirname(__DIR__);
- **Réponse retenue (résumé)** : onpeut aussi utiliser const pour déclarer une constante
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** : const déclaration à la compilation, ne peut pas être utilisée pour une expression dynamique. define() déclaration à l'execution, accepte des expressions dynamiques

### Échange n° 4

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :2mn
- **Prompt envoyé** : Error: Constant expression contains invalid operations
- **Réponse retenue (résumé)** :on recommande d'utiliser define() car on utilise des expressions calculés à l'execution comme dirname()
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** :dirname() est une expression qu'on calcule à l'execution , donc dynamique du coup on utilise define() mais pas const, car ce sont des chemins calculés

### Échange n° 5

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** : comment faire en sorte que faites en sorte que la connexion ne soit ouverte **qu'une seule fois** par requête, quel que soit le nombre d'appels à `connecter()`
- **Réponse retenue (résumé)** :utiliser une variable static dans la fonction connecter(), et vérifier avec une condition , initialiser si null et non si déja là
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** : on définit une $pdo avant dans la fonctoin avec static, comme cela il prend sa dernière valeur à chaque appel de la fonction, d'où on peut faire la vérification si elle était déja appelée ou pas

### Échange n° 6

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** : que veux dire le -t php -S localhost:8000 -t public
- **Réponse retenue (résumé)** : elle permet de dire que la racine du serveur ets public
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** :la racine du server est le dossier public grace à -t dans la commande

### Échange n° 7

- **Partie / niveau** :1
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** : ici on doit ajouter public define('RACINE', dirname(__DIR__));
- **Réponse retenue (résumé)** :Non, ne pas ajouter public dans la racine juste pour ressembler à celui du serveur car c'est celui de la racine globale du projet
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :mettre RACINE racine de tout le projet, mettre PUBLIC_DIR pour les dossiers accessibles depuis le navigateur et DB_FILE l'emplacement de la base

### Échange n° 8

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :15mn
- **Prompt envoyé** : <?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (___($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('___', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
tu peux expliquer et remplir les trous stp
- **Réponse retenue (résumé)** : elle gère le routage de ton application, prend les paramèters $methode(get post,...), $chemin pour le chemin et $routes. ce qui manque preg_match et intval
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** : elle gère le routage de l'application. preg_match pour vérifier si une chaîne correspond à une expression régulière, et le résultat est plus de 1 si il trouve, d'où la condition après preg_match(...) !== 1 continue si rien n'est touvée. array_map() permet d'appliquer une fonction à chaque élément d'un tableau et intval c'est convertir chaque valeur en entier

### Échange n° 9

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :3mn
- **Prompt envoyé** : c'est quoi une regex?
- **Réponse retenue (résumé)** : expression régulière, suite de caractère qui permet de rechercher, vérifier oiu indentifier un motif dans un chaîne de caractères
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : documentation
- **Apprentissage (une phrase, avec vos mots)** : elle permet de trouver dans une suite de caractère une suite de caractère spécifique qui est délimité par des caractères spéciaux

### Échange n° 10

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** : Complétez les motifs. Le chemin `/equipements/3` doit capturer `3`, le chemin `/equipements/abc` ne doit correspondre à rien.
['GET',  '#^/equipements/(___)$#',      'action_detail'],
- **Réponse retenue (résumé)** :['GET', '#^/equipements/([0-9]+)$#', 'action_detail'],
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** : [0-9] pour accepter les chiffres, + pour au moins un chiffre, \d+ peut remplacer [0-9]

### Échange n° 11

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** : tu m''expliques comment on fait ça? Remplacez le contenu de `public/index.php` : il inclut les fichiers de `src/`, charge la table des routes et appelle `repartir()` avec la méthode et le chemin courants. Ce fichier ne contient aucune logique d'application.
- **Réponse retenue (résumé)** : inclure les fichiers nécessaires qui contient les méthodes nécessaires, comprendre la structure et ajuster les valeurs dedans
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : inclure les fichiers nécessaires, router routes et actions, bien declarer kes méthodes et chemins, et utiliser repartir($methode, $chemin, $routes);

### Échange n° 12

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** : Uncaught Error: Call to undefined function action_accueil() in C:\Users\Admin\Downloads\ITU\Harmonisation_competences\m1-pret-materiel\seance-03\src\router.php:17
- **Réponse retenue (résumé)** : erreur car la méthode n'est pas définie
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : je n'ai pas inclus actions.php qui contenait les méthodes

### Échange n° 13

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** : if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.'); y a til une erreur?
- **Réponse retenue (résumé)** : non pas d'erreur dedans
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 14

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** :Uncaught Error: Call to undefined function erreur()
- **Réponse retenue (résumé)** : me^me erreur que le précedent la fonction n'est pas définie
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** : il faut aussi définir la fonction erreur() qu'on utilise dans repartir(), je l'ai définie dans actions.php

### Échange n° 15

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :Invoke-WebRequest : Impossible de trouver un paramètre correspondant au nom « X ».
Au caractère Ligne:1 : 6
+ curl -X POST localhost:8000/equipements
- **Réponse retenue (résumé)** : powershell est le problème
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : changé en cmd et on a la réponse Méthode non autorisée pour cette adresse.

### Échange n° 16

- **Partie / niveau** : 3
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** :`vue($gabarit, $donnees, $titre)` exécute le gabarit avec les données reçues, capture son affichage, puis l'insère dans `layout.php`. Elle utilise `extract`, `ob_start` et `ob_get_clean`. montre moi un exemple stp
- **Réponse retenue (résumé)** :extract transforme les données, ob_get_clean prend les données et le met dans $contenu , $gabarit après ob_start
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : documentation
- **Apprentissage (une phrase, avec vos mots)** : extract prend les arrayz et le met en key=>value, ob_start puis le html la page, suivi de ob_getclean qui le met dans la variable et affiche ce variable dans layout.php  

### Échange n° 17

- **Partie / niveau** :3
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** :pourquoi dans mon affichage je vois une page qui affiche le code html mais pas la page? avec <pre> et span id =PING_CONTENT_PUSH_NOTIFICATION
- **Réponse retenue (résumé)** :enlever header('Content-Type: text/plain');
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** : il y a un header('Content-Type: text/plain'); dans le index.php que je dois enlever ou changer en header('Content-Type: text/html; charset=UTF-8');pour un code html

### Échange n° 18

- **Partie / niveau** :3
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** :$equipements = $stmt->fetchAll();
    vue('liste.php', $equipements, 'Equipements'); ;
ici j'ai Undefined variable $equipements
- **Réponse retenue (résumé)** : tableau est passé en 2e argument pour vue()
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : vue fait extract() dedans pour le 2e argument, donc pour un tableau on ne peut le faire car il crée une variable pour chaque clé du tableau pas pour le tableau

### Échange n° 19

- **Partie / niveau** :3
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** :Tous les liens et actions de formulaire passent par `url()`. Aucune adresse `.php` n'apparaît dans le HTML. et je dois remplir les fonctions function classe_etat() {}

function url() {} function rediriger() {}
- **Réponse retenue (résumé)** : créer la fonction url qui utilise la racine du projet dedans
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :on créer url et on l'utilise pour simplifier les urls en ajoutant de bas la racine, du coup tout de suite l'addresse sans racine

### Échange n° 20

- **Partie / niveau** :3
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** :Failed to launch 'localhost:' because the scheme does not have a registered handler.
- **Réponse retenue (résumé)** : erreur dans la définition dans url qui devait être "/"
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :documentation
- **Apprentissage (une phrase, avec vos mots)** :savoir le dossier racine du projet et où commencer les adresses

### Échange n° 21

- **Partie / niveau** :3
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** :comment on procède stp? `erreur($code, $message)` envoie le code HTTP correspondant et affiche `templates/erreur.php` dans la mise en page.
- **Réponse retenue (résumé)** : on créer la fonction puis remplir la template et l'afficher avec vue
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :erreur() prend les réponses http et affiches ces réponses , et on choisis de les afficher dans la page c'est pourquoi la template

### Échange n° 22

- **Partie / niveau** :3
- **Essai seul avant le prompt (durée, résultat)** :10mn
- **Prompt envoyé** :mais comment l'utiliser? dans vue() ? ou bien où est ce qu'on l'appelle?
- **Réponse retenue (résumé)** : on l'appelle dans le controlleur, à l'endroit ou on détecte la vue
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :en vrai il était déja dans rediriger mais il fallait juste définr la fonction

### Échange n° 23

- **Partie / niveau** :6
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :Routes à paramètres nommés | Écrire les routes sous la forme `/equipements/{id}` et construire le motif régulier automatiquement dans le routeur |
tu m'expliques les étapes à faire stp
- **Réponse retenue (résumé)** :déclare les routes en paramètres nommés, Crée une fonction qui transforme la route en expression régulière,Cherche une route correspondante et appelr l'action avec paramètres
- **Réponse rejetée ou modifiée, avec la raison** :je n'ai pas encore compris
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 24

- **Partie / niveau** :6
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** :tu peux m'expliquer le but, pourquoi faire  ça? paramètre nommés et construire le motif régulier dans le routeur
- **Réponse retenue (résumé)** :paramètre nommé ex /equipements/{id}, on récupère l'id
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : documentation
- **Apprentissage (une phrase, avec vos mots)** :en fait dans la route au lieu de expression régulière on a /equipements/{id} et on essai de prendre id pour le mettre en paramètre

### Échange n° 25

- **Partie / niveau** :6
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** :donc on a besoin d'avoir une expression régulière pour vérifier si une adresse correspond à une route?
- **Réponse retenue (résumé)** :oui, expression régulière est une des façons de lire cet adresse
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :on change la route en expression régulière pour avoir les params

### Échange n° 26

- **Partie / niveau** :6
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** :static fn (array $match): string => '(?P<' . $match[1] . '>[^/]+)',  explication
- **Réponse retenue (résumé)** :elle transforme le string en expression régulière
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : le fn je ne savais pas que c'était une arrow function de php

### Échange n° 27

- **Partie / niveau** :6
- **Essai seul avant le prompt (durée, résultat)** :5mn
- **Prompt envoyé** :est ce la même chose? ['GET', '/equipements', 'liste_equipements'],
    ['GET', '/equipements/{id}', 'detail_equipement'],

    'GET' => [
        '/equipements' => 'liste_equipements',
        '/equipements/{id}' => 'detail_equipement',
    ],
- **Réponse retenue (résumé)** : oui mais structure différente
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :elle ne correspond pas au boucle dans repartir() donc on ne peut pas l'utiliser dans le notre

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Uncaught Error: Call to undefined function action_accueil() in C:\Users\Admin\Downloads\ITU\Harmonisation_competences\m1-pret-materiel\seance-03\src\router.php:17 | PHP essaie d'exécuter la fonction action_accueil(), mais qu'il ne la trouve pas | inclure actions.php dans index.php| il faut définir les actions à utiliser avant de l'utiliser |
| Uncaught Error: Call to undefined function erreur() in C:\Users\Admin\Downloads\ITU\Harmonisation_competences\m1-pret-materiel\seance-03\src\router.php:17 | PHP essaie d'exécuter la fonction erreur(), mais qu'il ne la trouve pas | créer la fonction dans actions.php| il faut définir les actions à utiliser avant de l'utiliser |
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :A
- **Démarche suivie** : demander une explication et comprendre ce qu'on veut faire d'abord, puis le faire
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** : je ne comprenais pas vraiment touts ce que l'on devait faire au début (transformer en expression régulière pour pouvoir prendre les paramètres), du coup il faut comprendre ce qu'on doit faire.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> le point d'entrée unique c'est utiliser q'un seul fichier ex index.php pour afficher toutes les autres pages qu'on veut. Au lieu d'ouvrir un par un les fichier on utilise qu'un seul , et dans les adresses en haut il n'y a plus le nom des fichiers.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> à cause de -t dans le commande php -S localhost:8000 -t 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> c'est ce qu'on obtient dans l'adresse après le port.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 on ne retrouve pas la page et 405 ce n'est pas la bonne methode(get, post)

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start permet de capturer dans une variable les html après lui dans une variable grace à ob_get_clean, pour l'afficher comme paramètre dans un html(ici layout) 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> SQL dans les actions, fonctions globales

---

## 9. Bilan

- **Une notion maintenant claire** : comment on prend les paramètres depuis l'url, comment afficher les vues, et les valeurs du $_serveur
- **Une notion encore floue** : la partie où je devais changer le sqlite, je ne comprends pas ce qu'on devait avoir
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.fonctions globales
  2.SQL dans les actions
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
