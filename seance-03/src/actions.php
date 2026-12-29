<?php

function action_accueil(){
    vue('accueil.php', [], 'Accueil');
}

function action_liste(){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    $recherche = $_GET['q'] ?? null;
    $stmt = $pdo->prepare('SELECT * FROM equipements where DESIGNATION like ? '); 
    $stmt->execute(['%'.$recherche.'%']);
    $equipements = $stmt->fetchAll();
    vue('liste.php', ['equipements' => $equipements, 'activePage' => 'liste'], 'Equipements'); 
}

function action_detail($parametre){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements where id = ?');
    $stmt->execute([$parametre]);
    $equipement = $stmt->fetch();
    // historique des prets
    $stmt = $pdo->prepare('SELECT * FROM prets where equipement_id = ? order by date_sortie desc');
    $stmt->execute([$parametre]);
    $prets = $stmt->fetchAll();
    vue('detail.php', ['equipement' => $equipement, 'prets' => $prets], $equipement['designation']); 
}

function action_formulaire($id = null){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    $equipementsDispo = $pdo->query('SELECT * FROM equipements where etat = "Disponible" ORDER BY reference ')->fetchAll();
    $erreurs = [];

    $emprunteur = '';
    $email = '';
    $equipement = '';
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    $equipementSelectionne = $id ?? ($_GET['equipement'] ?? null);
    vue('formulaire.php', [
        'equipementsDispo' => $equipementsDispo, 
        'erreurs' => $erreurs,
        'emprunteur' => $emprunteur,
        'equipement' => $equipement,
        'email' => $email,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
        'equipementSelectionne' => $equipementSelectionne,
        'activePage' => 'formulaire'
        ], 'Nouveau prêt'
    ); 
}

function action_enregistrer(){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    $equipementsDispo = $pdo->query('SELECT * FROM equipements where etat = "Disponible" ORDER BY reference ')->fetchAll();
    $erreurs = [];
    $emprunteur = $_POST['emprunteur'];
    $email = $_POST['email'];
    $equipement = $_POST['equipement'];
    $date_sortie = $_POST['date_sortie'];
    $date_retour = $_POST['date_retour'];
    $remarques = $_POST['remarques'];

    if ($emprunteur === '') { $erreurs[] = "Le nom est obligatoire."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))  { $erreurs[] = "L'adresse e-mail est invalide."; }
    if ($date_sortie === '' || $date_retour === '') { $erreurs[] = "Les deux dates sont obligatoires."; }
    if ($date_sortie !== '' && $date_retour ==! '') {  if ($date_sortie > $date_retour) { $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";  } }
    $referencesDispo = array_column($equipementsDispo, 'reference');
    if (!(in_array($equipement, $referencesDispo, true)))  { $erreurs[] = "Cet équipement n'est pas disponible."; }

    if (empty($erreurs)) {
        try {
        $pdo->beginTransaction();
        // prendre ld de l'équipement
        $stmt = $pdo->prepare("SELECT id FROM equipements WHERE reference = ? ");
        $stmt->execute([$equipement]);
        $equipementId = $stmt->fetchColumn();
        if (!$equipementId) { throw new Exception("equipement introuvable"); }
        // enregister pret
        $stmt = $pdo->prepare("INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) 
        VALUES (?, ?, ?, ?, ?, NULL, ?)");
        $stmt->execute([
            $equipementId,
            $emprunteur,
            $email,
            $date_sortie,
            $date_retour,
            $remarques
            ]);
        // passer équipement à prêter
        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$equipementId]);
        $pdo->commit();
        header('Location: /detail.php?id='.$equipementId);
        rediriger('equipements/'.$equipementId);
        } catch (\Throwable $e) {
        if ($pdo->inTransaction()) { 
            $pdo->rollback();
        }
        $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
        }
    }
    $equipementSelectionne = $_GET['equipement'] ?? null;
    vue('formulaire.php', [
        'equipementsDispo' => $equipementsDispo, 
        'erreurs' => $erreurs,
        'emprunteur' => $emprunteur,
        'equipement' => $equipement,
        'email' => $email,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
        'equipementSelectionne' => $equipementSelectionne,
        'activePage' => 'formulaire'
        ], 'Nouveau prêt'
    ); 
}

function action_retour($equipementId){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    // prendre l'équipement depuis l'id
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = ? ");
    $stmt->execute([$equipementId]);
    $equipement = $stmt->fetch();
    $Aujourdhui = date('Y-m-d');
    $date_retour_effective = $_POST['date_retour_effective'];
    if ($date_retour_effective < $Aujourdhui) { $erreurs[] = "il faut une date valide."; }
    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ?");
            $stmt->execute([$date_retour_effective, $pret['id']]);


            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $stmt->execute([$equipementId]);
            $pdo->commit();
            rediriger('/equipements');
        }catch (\Throwable $e) {
            if ($pdo->inTransaction()) { 
                $pdo->rollback();
            }
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du retour.";
        }
    }
    vue('retour.php', [
        'equipement' => $equipement,
        'equipementId' => $equipementId,
        'erreurs' => $erreurs
        ], 'Nouveau prêt'
    ); 
}

function action_dateRetourEffective($equipementId){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    // prendre l'équipement depuis l'id
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = ? ");
    $stmt->execute([$equipementId]);
    $equipement = $stmt->fetch();

    $stmt = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? order by date_sortie desc limit 1");
    $stmt->execute([$equipementId]);
    $pret = $stmt->fetch();

    $erreurs = [];
    $Aujourdhui = date('Y-m-d');
    $date_retour_effective = '';
    vue('retour.php', [
        'equipement' => $equipement,
        'equipementId' => $equipementId,
        'erreurs' => $erreurs,
        ], 'Nouveau prêt'
    ); 
}

