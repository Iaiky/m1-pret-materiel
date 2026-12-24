<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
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
          <div class="container m-2 mt-4">
            <h2>Équipements</h2>
            <div class="table-responsive border border-1 ">
              <table class="table table-striped table-hover table-responsive align-middle ">
                <thead>
                  <tr>
                    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(empty($equipements)): ?>
                    <div>Aucun équipement</div>
                  <?php endif; ?> 
                  <?php foreach ($equipements as $eq): ?>
                  <?php $etat = match ($eq['etat']) {
                    'Disponible' => 'success',
                    'Prêté' => 'warning',
                    'En panne' => 'danger',
                  } ?>
                  <tr>
                    <td><?= e($eq['reference']); ?></td>
                    <td><?= e($eq['designation']); ?></td>
                    <td><span class="badge text-bg-<?= $etat ?>"><?= e($eq['etat']); ?></span></td>
                    <td><a class="btn border-primary rounded btn-sm" href="./detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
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
  </div>
</body>
</html>