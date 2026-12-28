<div class="container d-flex justify-content-between flex-column align-items-center ">
    <div class="w-100 mt-5">
        <main class="mt-2">
          <div class="container m-2 mt-4">
            <h2>Erreur <?= (int) $code ?></h2>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        </main>
    </div>
</div>