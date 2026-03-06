<?php
$__title = 'Admin — Tableau de bord';
require_once 'includes/header.php';
requireAdmin();

$db = getDB();
$today_start = date('Y-m-d 00:00:00');
$today_end   = date('Y-m-d 23:59:59');
$week_start  = date('Y-m-d 00:00:00', strtotime('monday this week'));

$total      = $db->query("SELECT COUNT(*) FROM passages")->fetchColumn();
$today_n    = $db->query("SELECT COUNT(*) FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end'")->fetchColumn();
$week_n     = $db->query("SELECT COUNT(*) FROM passages WHERE entree >= '$week_start'")->fetchColumn();
$presents   = $db->query("SELECT COUNT(*) FROM passages WHERE sortie IS NULL AND entree BETWEEN '$today_start' AND '$today_end'")->fetchColumn();
$employes_d = $db->query("SELECT COUNT(*) FROM passages WHERE type_pers='employe' AND entree BETWEEN '$today_start' AND '$today_end'")->fetchColumn();
$visiteurs_d= $db->query("SELECT COUNT(*) FROM passages WHERE type_pers='visiteur' AND entree BETWEEN '$today_start' AND '$today_end'")->fetchColumn();

$recents = $db->query("SELECT p.*, u.nom as agent_nom FROM passages p LEFT JOIN users u ON p.agent_id=u.id ORDER BY p.entree DESC LIMIT 15")->fetchAll();
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-sub">Vue globale — <?= date('d/m/Y H:i') ?></p>
  </div>

  <div class="stats-grid">
    <div class="stat-card" style="--c:var(--accent)">
      <div class="stat-icon">📁</div>
      <div class="stat-label">Total passages</div>
      <div class="stat-value"><?= $total ?></div>
    </div>
    <div class="stat-card" style="--c:#00c4f0">
      <div class="stat-icon">📅</div>
      <div class="stat-label">Aujourd'hui</div>
      <div class="stat-value"><?= $today_n ?></div>
    </div>
    <div class="stat-card" style="--c:var(--warning)">
      <div class="stat-icon">📆</div>
      <div class="stat-label">Cette semaine</div>
      <div class="stat-value"><?= $week_n ?></div>
    </div>
    <div class="stat-card" style="--c:var(--safe)">
      <div class="stat-icon">🏢</div>
      <div class="stat-label">Présents maintenant</div>
      <div class="stat-value"><?= $presents ?></div>
    </div>
    <div class="stat-card" style="--c:#00c4f0">
      <div class="stat-icon">👷</div>
      <div class="stat-label">Employés / jour</div>
      <div class="stat-value"><?= $employes_d ?></div>
    </div>
    <div class="stat-card" style="--c:var(--accent2)">
      <div class="stat-icon">🧑‍💼</div>
      <div class="stat-label">Visiteurs / jour</div>
      <div class="stat-value"><?= $visiteurs_d ?></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title">🕐 15 derniers passages</span>
      <a href="admin_liste.php" class="btn btn-ghost btn-sm">Voir tout →</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Nom</th><th>Type</th><th>Motif</th><th>Entrée</th><th>Sortie</th><th>Durée</th><th>Statut</th><th>Agent</th></tr>
        </thead>
        <tbody>
          <?php foreach($recents as $p): ?>
          <tr>
            <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
            <td><span class="badge <?= $p['type_pers']==='employe'?'badge-employe':'badge-visiteur' ?>"><?= $p['type_pers']==='employe'?'👷 Employé':'🧑‍💼 Visiteur' ?></span></td>
            <td><?= htmlspecialchars($p['motif']??'—') ?></td>
            <td><?= date('d/m H:i', strtotime($p['entree'])) ?></td>
            <td><?= $p['sortie'] ? date('H:i', strtotime($p['sortie'])) : '<span style="color:var(--muted)">—</span>' ?></td>
            <td><?= formatDuree($p['duree_min']) ?></td>
            <td><?= $p['sortie'] ? '<span class="badge badge-sorti"><span class="dot"></span> Sorti</span>' : '<span class="badge badge-present"><span class="dot"></span> Présent</span>' ?></td>
            <td><span class="chip"><?= htmlspecialchars($p['agent_nom']??'—') ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
