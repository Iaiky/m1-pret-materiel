<!-- %" OR 1 = 1 OR DESIGNATION like "% -->
<?php 
$titrePage = 'Liste';
$activePage = 'liste';
require __DIR__ . '/inc/header.php';
$recherche = $_GET['q'] ?? null;
$stmt = $pdo->prepare('SELECT * FROM equipements where DESIGNATION like ? '); 
$stmt->execute(['%'.$recherche.'%']);
$equipements = $stmt->fetchAll();
?>
    <div class="container d-flex justify-content-between flex-column align-items-center  min-vh-100">
      <div class="w-100 mt-5">
        <main class="mt-2">
          <div class="container m-2 mt-4">
            <h2>Équipements</h2>
              <form action="liste.php" method="get" class="border border-1 p-3">
                <div class="form-field d-flex gap-1">
                  <input type="text" id="recherche" name="q" class="form-control w-50">
                  <button type="submit" class="btn btn-primary">rechercher</button>
                </div>              
              </form>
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

<?php  
require __DIR__ . '/inc/footer.php';
?>