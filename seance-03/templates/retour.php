

<div class="container d-flex justify-content-between flex-column align-items-center  min-vh-100">
    <div class="w-100 mt-5">
        <main class="mt-2">
            <div class="container fluid m-2 mt-4">
            <h2>Retour de l'équipement : <?= e($equipement['designation']); ?></h2>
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

                <div class="form-field mb-3 col-12 col-md-6 col-lg-12">
                  <label for="date_retour_effective" class="form-label">Date de retour effective</label>
                  <input type="date" id="date_retour_effective" name="date_retour_effective" required class="form-control" value="<?= e($date_retour_effective) ?>">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </main>    
    </div>
</div>

        
