<?php
$__title = "Passages du jour";
require_once 'includes/header.php';

$db = getDB();
$today_start = date('Y-m-d 00:00:00');
$today_end   = date('Y-m-d 23:59:59');

// Quick exit action
if (isset($_POST['sortie_id'])) {
    $id  = (int)$_POST['sortie_id'];
    $now = date('Y-m-d H:i:s');
    $st  = $db->prepare("SELECT entree FROM passages WHERE id=?");
    $st->execute([$id]);
    $entree = $st->fetchColumn();
    $duree  = (int) round((strtotime($now) - strtotime($entree)) / 60);
    $db->prepare("UPDATE passages SET sortie=?, duree_min=? WHERE id=?")->execute([$now, $duree, $id]);
    header('Location: accueil_jour.php?ok=1');
    exit;
}

$passages = $db->query("SELECT * FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end' ORDER BY entree DESC")->fetchAll();
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Passages du jour</h1>
    <p class="page-sub"><?= date('d/m/Y') ?> — <?= count($passages) ?> enregistrement(s)</p>
  </div>

  <?php if(isset($_GET['ok'])): ?>
    <div class="alert alert-success">✅ Sortie enregistrée avec succès.</div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      <span class="card-title">📋 Liste du jour</span>
      <a href="accueil_print.php" target="_blank" class="btn btn-ghost btn-sm">🖨️ Imprimer</a>
    </div>
    <?php if($passages): ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nom &amp; Prénom</th>
            <th>Type</th>
            <th>Téléphone</th>
            <th>Motif</th>
            <th>Entrée</th>
            <th>Sortie</th>
            <th>Durée</th>
            <th>Statut</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($passages as $p): ?>
          <tr>
            <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
            <td>
              <span class="badge <?= $p['type_pers']==='employe'?'badge-employe':'badge-visiteur' ?>">
                <?= $p['type_pers']==='employe'?'👷 Employé':'🧑‍💼 Visiteur' ?>
              </span>
            </td>
            <td><span class="chip"><?= htmlspecialchars($p['telephone']??'—') ?></span></td>
            <td><?= htmlspecialchars($p['motif']??'—') ?></td>
            <td><?= date('H:i:s', strtotime($p['entree'])) ?></td>
            <td><?= $p['sortie'] ? date('H:i:s', strtotime($p['sortie'])) : '<span style="color:var(--muted)">—</span>' ?></td>
            <td><?= formatDuree($p['duree_min']) ?></td>
            <td>
              <?php if($p['sortie']): ?>
                <span class="badge badge-sorti"><span class="dot"></span> Sorti</span>
              <?php else: ?>
                <span class="badge badge-present"><span class="dot"></span> Présent</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if(!$p['sortie']): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="sortie_id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Sortie</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty"><div class="empty-icon">📭</div><p>Aucun passage enregistré aujourd'hui</p></div>
    <?php endif; ?>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
