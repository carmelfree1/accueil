<?php
$__title = 'Admin — Tous les passages';
require_once 'includes/header.php';
requireAdmin();

$db = getDB();
$passages = $db->query("SELECT p.*, u.nom as agent_nom FROM passages p LEFT JOIN users u ON p.agent_id=u.id ORDER BY p.entree DESC")->fetchAll();
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Tous les passages</h1>
    <p class="page-sub"><?= count($passages) ?> enregistrement(s) au total</p>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title">📋 Registre complet</span>
      <div style="display:flex;gap:8px">
        <a href="admin_filtres.php" class="btn btn-ghost btn-sm">🔍 Filtrer</a>
        <a href="admin_print.php" target="_blank" class="btn btn-ghost btn-sm">🖨️ Imprimer</a>
      </div>
    </div>
    <?php if($passages): ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Nom &amp; Prénom</th><th>Type</th><th>Téléphone</th><th>Motif</th><th>Entrée</th><th>Sortie</th><th>Durée</th><th>Statut</th><th>Agent</th></tr>
        </thead>
        <tbody>
          <?php foreach($passages as $i=>$p): ?>
          <tr>
            <td style="color:var(--muted)"><?= $p['id'] ?></td>
            <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
            <td><span class="badge <?= $p['type_pers']==='employe'?'badge-employe':'badge-visiteur' ?>"><?= $p['type_pers']==='employe'?'👷 Emp.':'🧑‍💼 Visit.' ?></span></td>
            <td><span class="chip"><?= htmlspecialchars($p['telephone']??'—') ?></span></td>
            <td><?= htmlspecialchars($p['motif']??'—') ?></td>
            <td><?= date('d/m/Y H:i', strtotime($p['entree'])) ?></td>
            <td><?= $p['sortie'] ? date('d/m/Y H:i', strtotime($p['sortie'])) : '<span style="color:var(--muted)">—</span>' ?></td>
            <td><?= formatDuree($p['duree_min']) ?></td>
            <td><?= $p['sortie'] ? '<span class="badge badge-sorti"><span class="dot"></span> Sorti</span>' : '<span class="badge badge-present"><span class="dot"></span> Présent</span>' ?></td>
            <td><span class="chip"><?= htmlspecialchars($p['agent_nom']??'—') ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty"><div class="empty-icon">📭</div><p>Aucun passage enregistré</p></div>
    <?php endif; ?>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
