<?php

require __DIR__ . '/inc/db.php';
$pdo = connecter();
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
  if (in_array($equipement, $referencesDispo, true))  { $erreurs[] = "Cet équipement n'est pas disponible."; }

  if (empty($erreurs)) {
    try {
      $pdo->beginTransaction();
      // prendre ld de l'équipement
      $stmt = $pdo->prepare("SELECT id FROM equipements WHERE reference = ? ");
      $stmt->execute([$equipement]);
      $equipementId = $stmt->fetchColumn();
      if (!$equipementId) { throw new Exception("equipement introuvable"); }
      // enregister pret
      $stmt = $pdo->prepare("INSERT INTO pret (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) 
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
      $stmt = $pdo->prepare("UPDATE equipements SET statut = 'Prêté' WHERE id = ?");
      $stmt->execute([$equipementId]);
      $pdo->commit();
      header('Location: /liste.php');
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

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header class="border-bottom border-1 fixed-top">
        <nav class="navbar navbar-expand-lg ">
            <div class="container">
                <a class="navbar-brand" href="#">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link " aria-current="page" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                    <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm"
                        id="themeToggle"
                    >
                        🌙 Mode sombre
                    </button>
                </div>
                
            </div>
        </nav>
    </header>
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
          <form action="formulaire.php" method="post" class="border border-1 p-3">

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
                  <option value="<?php $eq['id'] == $equipementSelectionne ? $eq['reference']." selected" : $eq['reference'] ?>"><?= $eq['designation'] ?></option>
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

    <footer>
      <div class="container text-center border-top pt-3 mt-3">
        <div class="text-muted">
          <p>© 2026 ITUniversity</p>
        </div>
      </div>
    </footer>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
      const themeToggle  = document.getElementById('themeToggle');
      const html = document.documentElement;
      let currentTheme = localStorage.getItem('theme') || 'light';
      html.setAttribute('data-bs-theme', currentTheme);
      updateButton();
      themeToggle.addEventListener('click', () => {

          currentTheme = currentTheme === 'light' ? 'dark' : 'light';

          html.setAttribute('data-bs-theme', currentTheme);

          localStorage.setItem('theme', currentTheme);

          updateButton();
      });
      function updateButton() {
          if (currentTheme === 'dark') {
              themeToggle.innerHTML = '☀️ Mode clair';
          } else {
              themeToggle.innerHTML = '🌙 Mode sombre';
          }
      }
    </script>
</body>
</html>