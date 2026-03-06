<?php
$__title = 'Accueil';
require_once 'includes/header.php';

$db = getDB();
$agentId = $__user['id'];

$today_start = date('Y-m-d 00:00:00');
$today_end   = date('Y-m-d 23:59:59');

$nbEntrees  = $db->query("SELECT COUNT(*) FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end'")->fetchColumn();
$nbPresents = $db->query("SELECT COUNT(*) FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end' AND sortie IS NULL")->fetchColumn();
$nbSorties  = $db->query("SELECT COUNT(*) FROM passages WHERE sortie BETWEEN '$today_start' AND '$today_end'")->fetchColumn();
$nbEmployes = $db->query("SELECT COUNT(*) FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end' AND type_pers='employe'")->fetchColumn();
$nbVisit    = $db->query("SELECT COUNT(*) FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end' AND type_pers='visiteur'")->fetchColumn();

$presents = $db->query("SELECT * FROM passages WHERE entree BETWEEN '$today_start' AND '$today_end' AND sortie IS NULL ORDER BY entree DESC")->fetchAll();
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Bonjour, <?= htmlspecialchars(explode(' ', $__user['nom'])[0]) ?> 👋</h1>
    <p class="page-sub">Tableau de bord — <?= date('l d F Y', time()) ?></p>
  </div>

  <!-- Clock -->
  <div class="clock-wrap" style="margin-bottom:24px">
    <div class="live-clock" id="liveClock"><?= date('H:i:s') ?></div>
    <div class="live-date"><?= date('l d F Y') ?></div>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card" style="--c:var(--accent)">
      <div class="stat-icon">🚶</div>
      <div class="stat-label">Entrées aujourd'hui</div>
      <div class="stat-value"><?= $nbEntrees ?></div>
    </div>
    <div class="stat-card" style="--c:var(--warning)">
      <div class="stat-icon">🏢</div>
      <div class="stat-label">Présents maintenant</div>
      <div class="stat-value"><?= $nbPresents ?></div>
    </div>
    <div class="stat-card" style="--c:var(--danger)">
      <div class="stat-icon">🚪</div>
      <div class="stat-label">Sorties</div>
      <div class="stat-value"><?= $nbSorties ?></div>
    </div>
    <div class="stat-card" style="--c:#00c4f0">
      <div class="stat-icon">👷</div>
      <div class="stat-label">Employés</div>
      <div class="stat-value"><?= $nbEmployes ?></div>
    </div>
    <div class="stat-card" style="--c:var(--accent2)">
      <div class="stat-icon">🧑‍💼</div>
      <div class="stat-label">Visiteurs</div>
      <div class="stat-value"><?= $nbVisit ?></div>
    </div>
  </div>

  <!-- Présents -->
  <?php if($presents): ?>
  <div class="section-title">Personnes présentes (<?= count($presents) ?>)</div>
  <?php foreach($presents as $p): ?>
    <div class="present-item">
      <div>
        <div class="pi-name"><?= htmlspecialchars($p['nom']) ?>
          <span class="badge <?= $p['type_pers']==='employe'?'badge-employe':'badge-visiteur' ?>" style="margin-left:8px">
            <?= $p['type_pers']==='employe'?'👷 Employé':'🧑‍💼 Visiteur' ?>
          </span>
        </div>
        <div class="pi-meta"><?= htmlspecialchars($p['motif']??'') ?><?= $p['telephone']?' · '.htmlspecialchars($p['telephone']):'' ?></div>
      </div>
      <div class="pi-time">Depuis <?= date('H:i', strtotime($p['entree'])) ?></div>
    </div>
  <?php endforeach; ?>
  <?php else: ?>
    <div style="color:var(--muted);font-size:14px;padding:16px 0">Aucune personne présente en ce moment.</div>
  <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
