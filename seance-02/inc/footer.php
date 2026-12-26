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