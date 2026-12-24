# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU005829 |
| **Nom et prénom** | RAKOTOARINIVO Iaikitiana Jean|
| **Date** | 21/12/2026|
| **Durée réelle** | 3heures sur 2 jours |
| **Dépôt public** | https://github.com/Iaiky/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | préparation seance-02 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:40 | 1 | Squelette `liste.html` complété (11 trous), 4 équipements saisis, 503 Service Unavailable sur validateur W3C | erreur 503 sur https://validator.w3.org/ donc j'ai pas encore vu mes erreurs | |
| 23:12 | 2 | Même squelette puis ajout du formulaire et complété (4 trous), remplir las 4 équipements dans options, tester champ vide, cliquer sur un label, observer le focus | | |
| 23:36 | 3 | Navigation responsive avec marque, 2 liens, bouton repli sur mobile, lien de la page courante visible, le contenu est dans un conteneur avec marges cohérentes, Tableau avec ligne rayés, survol, etat affiché avec pastille de couleur, Bouton action petit avec contour bleu, formulaire avec style bootstrap, et les dates sur m^me ligne en md, bouton principale plein, footer text discret, centré, séparé du contenu | je ne me souviens pas des classes , et même avec la documentation ça prend beaucoup de temps avant de savoir si c'est ce qu'on doit utiliser | trouver les classes nécessaires et apprendre à les utiliser|
| 21:41| 4 | voir le rendu sur mobile grace aux outils de développement, faire une capture des pages sur 360,768 et 1280 | | |
| 22:01| 5 | création de la page detail selon la maquette | les puces de ul s'enlèvent lorsqu'on ajoute une classe bootstrap | je n'ai pas utilisé les classes bootstrap sur le ul|
| 22:49| 6 | ajout du bouton switch dark ou light mode, on ajoute le script qui l'utilise, on prend le bloc bouton et html et on modifie dans le script, en ajoutant un atribut sur click sur le bouton en sauvegardant le choix dans localstorage| | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. On sépare thead du tbody pour mettre en évidence les lignes en têtes du table qui contient en générale les titres des colonnes avec le corps du table qui contient la liste des lignes de données à afficher.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id on l'utilise surtout dans les css et le javascript pour modifier le bloc tandis que name c'est dans les formulaires qu'on l'utilise pour prendre las valeurs du champ associé é name. c'est le `name` qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie à partir de largeur 991px.  C'est la classe 'navbar-expand-lg' qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3
- **Essai seul avant le prompt** (durée, résultat) :10 mn
- **Prompt envoyé** : avec bootstrap 5.3, montre moi les classes à utiliser pour avoir une navigation responsive, bouton repli sur mobile
- **Réponse retenue** (résumé) : class navbar-expand-lg (ou md, xs, xl,...) selon la valeur de la largeur où on veut appliquer le changement, collapse avec data-bs-target et aria-controls qui le cible
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) 
- **Apprentissage** (une phrase, avec vos mots) : il faut connaitre les classes utilisés régulièrement mais surtout leurs effets, de chacun

### Échange n° 2

- **Partie / niveau** : 3
- **Essai seul avant le prompt** :10mn
- **Prompt envoyé** : les classes pour avoir un tableau Lignes rayées, survol, état affiché en pastille de couleur (vert, orange, rouge) stp
- **Réponse retenue** : table-striped, table-hover et badge pour les etats
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : utilisation dans le navigateur, on voit les effets
- **Apprentissage** : je me remémore les classes du bootstrap, table, table-hover, table-responsive, il faut se familiariser avec la syntaxe

### Échange n° 3

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 5
- **Prompt envoyé** : input type button onclick href=""
- **Réponse retenue** : type button n'accepte pas l'attribut href, on peut utiliser directement les classes sur <a>
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : tester sur l'affichage dans le navigateur
- **Apprentissage** : on peut utiliser les classes du bootstrap sur les balises <a>, et en vrai sur les balises normal aussi(div,p,...)

### Échange n° 4

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 5mn
- **Prompt envoyé** : class pour petit contour bleu
- **Réponse retenue** : border border-primary
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : tester sur l'affichage
- **Apprentissage** : les classes border pour ajouter une bordure, et regardant la documentation on trouve les autres attribut des bordures

### Échange n° 5

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 10mn
- **Prompt envoyé** : les classes nécessaires pour Formulaire | Champs pleine largeur avec le style Bootstrap, les deux dates côte à côte dès la largeur `md` | stp
- **Réponse retenue** : sur les champs, bootstrap a les classes : form-label pour les labels, form-control pour les input et form-select pour les listes déroulantes, w-100 pour full largeur
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : après ajout on voit sur le navigateur les changements
- **Apprentissage** : on a des styles pour les champs dans bootstrap, form-control, form-label et for-select

### Échange n° 6

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 2
- **Prompt envoyé** : comment rendre 2 champs responsives cote à cote dès la largeur md
- **Réponse retenue** : avec les classes row et col-md-6
- **Réponse rejetée ou modifiée** : rejetée, ajout de : "ils sont sur la même ligne que quand la largeur = md"
- **Vérification effectuée** : affichage sur le navigateur et pas fonctionné
- **Apprentissage** : on utilise les classes row pour ligne et on utilise les colonnes col-12 col-md-6 par exemple pour dire dès la largeur md , il occuppe 50%. Car il faut savoir que dans un row sur bootstrap les cols sont séparés en 12

### Échange n° 7

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 5
- **Prompt envoyé** : centrer le bouton dans form
- **Réponse retenue** : ajout de text-center sur le conteneur  du bouton
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : après modification on affiche dans le navigateur
- **Apprentissage** : text-center pour centrer, mais on peut utiliser flexbox aussi

### Échange n° 8

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 10
- **Prompt envoyé** : les classes pour Texte discret, centré, séparé du contenu
- **Réponse retenue** : texte discret c'est gris clair, text-muted pour l'avoir, et une bordure top pour la séparation
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : affichage dans le navigateur
- **Apprentissage** : texte discret c'est gris clair , bajout de bordure top pour la séparation

### Échange n° 9

- **Partie / niveau** : 3
- **Essai seul avant le prompt** : 5
- **Prompt envoyé** : class pour justify-content space between
- **Réponse retenue** : d-flex pour flex, et justify-content-between pour justify-content space between
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : affichage dans le navigateur
- **Apprentissage** : je sais le style mais je ne sais pas la classe ç utiliser en version bootstrap

### Échange n° 10

- **Partie / niveau** : 6
- **Essai seul avant le prompt** : 10mn
- **Prompt envoyé** : tu peux m'expliquer et me montrer les étapes à faire pour Activer `data-bs-theme="dark"` avec un bouton de bascule en JavaScript
- **Réponse retenue** : l'attribut est dans le html data-bs-theme qui contient le theme bootstrap à modifier, light /dark, ajouter un bouton  qui avec JS cible le html en haut et le toggle, on garde dans localstorage la valeur de l'etat
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : tester sur la navigation , bon
- **Apprentissage** : bloc ciblé le html car c'est là qu'on a mit l'attribut, button toggle, et la fonction dans le script, qui change l'attribut du bloc avec setAttribute, garder l'etat dans localstorage, créer la fonction qui toggle qu'utilise le bouton 

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : brouillonner avec l'IA
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : je n'arrive pas à commencer tout seul le code sans un exemple ou une instruction plus précise dans ce qu'on veut faire, un trigger.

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

> <html> pour dire que c'est un fichier html, <head> pour mettre les liens, le titre de la page avec les configurations nécessaires, titre et icone sur l'onglet en haut, <body> : le corps de la page, ce qu'on voit surtout dans le navigateur, <main> la partie corps dans le <body>

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> for c'est pour montrer le nom du champ que c'est celui-ci et id c'est pour les styles et js

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500px: moitié du width, à 900 full width

**4. Différence entre `container` et `container-fluid`**

> containerèfluid a un width de 100% prend toutes la valeur

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> ça dépend du qui est appelé en premier dans le header, ce qui est appelé au final est priorité

**6. Intérêt et coût d'un framework CSS**

>  si on maîtrise les classes, il est plus facile de modifier les styles et surtout ils sont par défaut assez correcte, mais c'est prédéfinie et pour quelqueschoses de détallée il faut utiliser style normal, et il faut bien maîtriser aussi les css pour mieux l'utiliser. 

---

## 7. Bilan

- **Une notion maintenant claire** : l'utilisation des classes bootstrap plus claire, son installaton et quelques attributs
- **Une notion encore floue** : sur <ul><li> en ajoutant des classes j'avaient pas pu garder les puces. et la hauteur de la page, avec min-vh-100 mais si je le diminue c'est cassé
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☒ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
