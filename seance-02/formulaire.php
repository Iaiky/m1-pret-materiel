<?php 
$titrePage = 'Nouveau prêt';
$activePage = 'formulaire';
require __DIR__ . '/inc/header.php';
$equipementsDispo = $pdo->query('SELECT * FROM equipements where etat = "Disponible" ORDER BY reference ')->fetchAll();

$erreurs = [];

$emprunteur = '';
$email = '';
$equipement = '';
$date_sortie = '';
$date_retour = '';
$remarques = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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
    } catch (\Throwable $e) {
      if ($pdo->inTransaction()) { 
        $pdo->rollback();
      }
      $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
    }
  }

}

$equipementSelectionne = $_GET['equipement'] ?? null;
?>
  <div class="container d-flex justify-content-between flex-column align-items-center  min-vh-100">
    <div class="w-100 mt-5">
      <main class="mt-2">
        <div class="container fluid m-2 mt-4">
          <h2>Nouveau prêt</h2>
          <?php if (!empty($erreurs)) : ?>
            <div class="alert alert-danger">
                <strong>Veuillez corriger les erreurs suivantes :</strong>

                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
          <?php endif; ?>
          <form action="" method="post" class="border border-1 p-3">

            <div class="form-field mb-3">
              <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
              <input type="text" id="emprunteur" name="emprunteur" required class="form-control" value="<?= e($emprunteur) ?>">
            </div>

            <div class="form-field mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" id="email" name="email" required class="form-control" value="<?= e($email) ?>">
            </div>

            <div class="form-field mb-3">
              <label for="equipement" class="form-label">Équipement</label>
              <select id="equipement" name="equipement" class="form-select">
                <?php if(empty($equipementsDispo)) :  ?>
                  <option>aucun equipement disponible</option>
                <?php endif;?>
                <?php foreach($equipementsDispo as $eq):  ?>
                  <option value="<?= e($eq['reference'])?>" <?= $eq['id'] == $equipementSelectionne ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                <?php endforeach; ?>
              </select>
              </div>

              <div class="row g-3">
                <div class="form-field mb-3 col-12 col-md-6 col-lg-12">
                  <label for="date_sortie" class="form-label">Date de sortie</label>
                  <input type="date" id="date_sortie" name="date_sortie" required class="form-control" value="<?= e($date_sortie) ?>">
                </div>
                <div class="form-field mb-3 col-12 col-md-6 col-lg-12">
                  <label for="date_retour" class="form-label">Retour prévu</label>
                  <input type="date" id="date_retour" name="date_retour" required class="form-control" value="<?= e($date_retour) ?>">
                </div>
              </div>

              <div class="form-field mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea id="remarques" name="remarques" rows="3" class="form-control"></textarea value="<?= e($remarques) ?>">
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
              </div>
          </form>
        </div>
      </main>
    </div>

<?php  
require __DIR__ . '/inc/footer.php';
?>