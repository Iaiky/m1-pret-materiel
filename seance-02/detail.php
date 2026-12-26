<?php  
$titrePage = 'Detail';
$activePage = 'detail';
require __DIR__ . '/inc/header.php';
$idequipement = $_GET['id'] ?? null;
$stmt = $pdo->prepare('SELECT * FROM equipements where id = ?');
$stmt->execute([$idequipement]);
$equipement = $stmt->fetch();
// historique des prets
$stmt = $pdo->prepare('SELECT * FROM prets where equipement_id = ? order by date_sortie desc');
$stmt->execute([$idequipement]);
$prets = $stmt->fetchAll();
?>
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
                                    <p class="d-flex align-items-center gap-3">
                                        <?= e($pret['emprunteur'])." . " .e(date('d/m', strtotime($pret['date_sortie']))). " → ".e(date('d/m', strtotime($pret['date_retour_prevue']))) ?>,  
                                        <?= !empty($pret['date_retour_effective']) ? e(date('d/m', strtotime($pret['date_retour_effective']))) : '' ?>
                                        <?php if($equipement['etat'] === 'Prêté' && empty($pret['date_retour_effective'])) : ?>
                                            <a href="retour.php?equipement=<?= $equipement['id'] ?>" class="btn btn-primary btn-sm">Enregistrer le retour</a>
                                        <?php endif; ?>
                                    </p>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </main>
        </div>
<?php  
require __DIR__ . '/inc/footer.php';
?>