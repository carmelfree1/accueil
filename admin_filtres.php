<?php
$__title = 'Admin — Recherche & Filtres';
require_once 'includes/header.php';
requireAdmin();

$db = getDB();

// Filters
$search    = trim($_GET['q'] ?? '');
$type      = $_GET['type'] ?? '';
$statut    = $_GET['statut'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to   = $_GET['date_to'] ?? '';
$heure_from= $_GET['heure_from'] ?? '';
$heure_to  = $_GET['heure_to'] ?? '';
$mois      = $_GET['mois'] ?? '';
$annee     = $_GET['annee'] ?? '';

$where = ['1=1'];
$params = [];

if ($search) {
    $where[] = '(p.nom LIKE ? OR p.telephone LIKE ? OR p.motif LIKE ?)';
    $params = array_merge($params, ["%$search%","%$search%","%$search%"]);
}
if ($type && in_array($type, ['employe','visiteur'])) {
    $where[] = 'p.type_pers = ?'; $params[] = $type;
}
if ($statut === 'present') { $where[] = 'p.sortie IS NULL'; }
if ($statut === 'sorti')   { $where[] = 'p.sortie IS NOT NULL'; }
if ($date_from) { $where[] = "date(p.entree) >= ?"; $params[] = $date_from; }
if ($date_to)   { $where[] = "date(p.entree) <= ?"; $params[] = $date_to; }
if ($heure_from){ $where[] = "strftime('%H:%M',p.entree) >= ?"; $params[] = $heure_from; }
if ($heure_to)  { $where[] = "strftime('%H:%M',p.entree) <= ?"; $params[] = $heure_to; }
if ($mois)      { $where[] = "strftime('%m',p.entree) = ?"; $params[] = str_pad($mois,2,'0',STR_PAD_LEFT); }
if ($annee)     { $where[] = "strftime('%Y',p.entree) = ?"; $params[] = $annee; }

$sql = "SELECT p.*, u.nom as agent_nom FROM passages p LEFT JOIN users u ON p.agent_id=u.id WHERE ".implode(' AND ',$where)." ORDER BY p.entree DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$passages = $stmt->fetchAll();

$annees = $db->query("SELECT DISTINCT strftime('%Y',entree) as y FROM passages ORDER BY y DESC")->fetchAll(PDO::FETCH_COLUMN);
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Recherche &amp; Filtres</h1>
    <p class="page-sub"><?= count($passages) ?> résultat(s)</p>
  </div>

  <!-- Filter form -->
  <div class="card" style="margin-bottom:20px">
    <div class="card-body">
      <form method="GET">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;margin-bottom:16px">
          <div class="field">
            <label>Recherche</label>
            <input class="f-input" type="text" name="q" placeholder="Nom, tél, motif…" value="<?= htmlspecialchars($search) ?>">
          </div>
          <div class="field">
            <label>Type</label>
            <select class="f-input" name="type">
              <option value="">Tous</option>
              <option value="employe"  <?= $type==='employe'?'selected':'' ?>>👷 Employé</option>
              <option value="visiteur" <?= $type==='visiteur'?'selected':'' ?>>🧑‍💼 Visiteur</option>
            </select>
          </div>
          <div class="field">
            <label>Statut</label>
            <select class="f-input" name="statut">
              <option value="">Tous</option>
              <option value="present" <?= $statut==='present'?'selected':'' ?>>Présent</option>
              <option value="sorti"   <?= $statut==='sorti'?'selected':'' ?>>Sorti</option>
            </select>
          </div>
          <div class="field">
            <label>Date début</label>
            <input class="f-input" type="date" name="date_from" value="<?= $date_from ?>">
          </div>
          <div class="field">
            <label>Date fin</label>
            <input class="f-input" type="date" name="date_to" value="<?= $date_to ?>">
          </div>
          <div class="field">
            <label>Heure début</label>
            <input class="f-input" type="time" name="heure_from" value="<?= $heure_from ?>">
          </div>
          <div class="field">
            <label>Heure fin</label>
            <input class="f-input" type="time" name="heure_to" value="<?= $heure_to ?>">
          </div>
          <div class="field">
            <label>Mois</label>
            <select class="f-input" name="mois">
              <option value="">Tous</option>
              <?php
              $moisNoms = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
              foreach($moisNoms as $i=>$mn): $v=str_pad($i+1,2,'0',STR_PAD_LEFT); ?>
                <option value="<?= $i+1 ?>" <?= $mois==(string)($i+1)?'selected':'' ?>><?= $mn ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Année</label>
            <select class="f-input" name="annee">
              <option value="">Toutes</option>
              <?php foreach($annees as $a): ?>
                <option value="<?= $a ?>" <?= $annee===$a?'selected':'' ?>><?= $a ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div style="display:flex;gap:10px">
          <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
          <a href="admin_filtres.php" class="btn btn-ghost">✕ Réinitialiser</a>
          <?php if($passages): ?>
          <a href="admin_print.php?<?= http_build_query($_GET) ?>" target="_blank" class="btn btn-ghost" style="margin-left:auto">🖨️ Imprimer ces résultats</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <?php if($passages): ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Nom &amp; Prénom</th><th>Type</th><th>Téléphone</th><th>Motif</th><th>Entrée</th><th>Sortie</th><th>Durée</th><th>Statut</th></tr>
        </thead>
        <tbody>
          <?php foreach($passages as $p): ?>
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
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty"><div class="empty-icon">🔍</div><p>Aucun résultat pour ces critères</p></div>
    <?php endif; ?>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
