# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU005829 |
| **Nom et prénom** | RAKOTOARINIVO Iaikitiana Jean|
| **Date** | 24/12/2026|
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
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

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

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
