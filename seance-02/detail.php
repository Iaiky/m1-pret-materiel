<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$idequipement = $_GET['id'] ?? null;
$stmt = $pdo->prepare('SELECT * FROM equipements where id = ?');
$stmt->execute([$idequipement]);
$equipement = $stmt->fetch();
// historique des prets
$stmt = $pdo->prepare('SELECT * FROM prets where equipement_id = ? order by date_sortie desc');
$stmt->execute([$idequipement]);
$prets = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>produit</title>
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
                        <li class="nav-item"><a class="nav-link" aria-current="page" href="liste.php">Équipements</a></li>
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
                    <div>
                        <a href="liste.php" class="btn btn-text fw-medium">← retour à la liste</a>
                    </div>
                    <div class="mt-2">
                        <div class=" container-fluid border p-3">
                            <table class="w-100 ">
                                <?php if(empty($equipement)) : ?>
                                    <div class="alert alert-danger">Erreur-404-Identifiant invalide ou inexistant</div>
                                <?php endif; ?>
                                <tr>
                                    <td><?= $equipement['reference'] ?></td>
                                    <td class="text-end"><?= e($equipement['designation']) ?></td>
                                    <td class="text-end">[<?= e($equipement['etat']) ?>]</td>
                                </tr>
                                <tr>
                                    <td>Salle B12</td>
                                    <td class="text-end">acheté en 2023 </td>
                                </tr>
                            </table>
                            <?php if($equipement['etat'] === 'Disponible') : ?>
                                <a href="formulaire.php?equipement=<?= $equipement['id'] ?>" class="btn btn-primary btn-sm mt-2">Emprunter</a>
                            <?php endif; ?>
                        </div>

                        <div class="container-fluid mt-3">
                            <p> <strong>Historique des prêts </strong>:</p>
                            <ul>
                                <?php foreach($prets as $pret) : ?>
                                <li>
                                    <p>
                                        <?= e($pret['emprunteur'])." . " .e(date('d/m', strtotime($pret['date_sortie']))). " → ".e(date('d/m', strtotime($pret['date_retour_prevue']))) ?> 
                                        <?= !empty($pret['date_retour_effective']) ? e(date('d/m', strtotime($pret['date_retour_effective']))) : '' ?>
                                    </p>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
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