
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="border-bottom border-1 fixed-top z-menu">
        <nav class="navbar navbar-expand-lg ">
            <div class="container">
                <a class="navbar-brand" href="<?= e(url('/')) ?>">M1-Prêt-Materiel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link <?= e(chemin_courant() === "/equipements" ? 'active' : '') ?>" aria-current="page" href="<?= e(url('/equipements')) ?>">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link <?= e(chemin_courant() === "/prets/nouveau" ? 'active' : '') ?>" aria-current="page" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a></li>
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

    <?= $contenu ?>

    <footer class="mt-auto">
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
</body>
</html>