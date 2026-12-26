<?php
$titrePage = 'Retour équipement';
$activePage = 'detail';
require __DIR__ . '/inc/header.php';
$equipementId = $_GET['equipement'] ?? null;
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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            header('Location: /Liste.php');
        }catch (\Throwable $e) {
            if ($pdo->inTransaction()) { 
                $pdo->rollback();
            }
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du retour.";
        }
    }
}

?>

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
            <form action="retour.php?equipement=<?=$equipementId ?>" method="post" class="border border-1 p-3">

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

        
<?php  
require __DIR__ . '/inc/footer.php';
?>