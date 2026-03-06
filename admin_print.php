<?php
require_once 'includes/auth.php';
requireLogin();
$db = getDB();

// Build filters from GET (admin can pass filter params)
$isAdm = isAdmin();
$where  = ['1=1'];
$params = [];

if ($isAdm) {
    // Admin can print filtered results
    $q         = trim($_GET['q'] ?? '');
    $type      = $_GET['type'] ?? '';
    $statut    = $_GET['statut'] ?? '';
    $date_from = $_GET['date_from'] ?? '';
    $date_to   = $_GET['date_to'] ?? '';
    $heure_from= $_GET['heure_from'] ?? '';
    $heure_to  = $_GET['heure_to'] ?? '';
    $mois      = $_GET['mois'] ?? '';
    $annee     = $_GET['annee'] ?? '';

    if ($q)         { $where[] = '(p.nom LIKE ? OR p.telephone LIKE ?)'; $params=array_merge($params,["%$q%","%$q%"]); }
    if ($type)      { $where[] = 'p.type_pers=?'; $params[]=$type; }
    if ($statut==='present') $where[]='p.sortie IS NULL';
    if ($statut==='sorti')   $where[]='p.sortie IS NOT NULL';
    if ($date_from) { $where[]="date(p.entree)>=?"; $params[]=$date_from; }
    if ($date_to)   { $where[]="date(p.entree)<=?"; $params[]=$date_to; }
    if ($heure_from){ $where[]="strftime('%H:%M',p.entree)>=?"; $params[]=$heure_from; }
    if ($heure_to)  { $where[]="strftime('%H:%M',p.entree)<=?"; $params[]=$heure_to; }
    if ($mois)      { $where[]="strftime('%m',p.entree)=?"; $params[]=str_pad($mois,2,'0',STR_PAD_LEFT); }
    if ($annee)     { $where[]="strftime('%Y',p.entree)=?"; $params[]=$annee; }
    $titre = "Registre des passages";
} else {
    // Accueil: only today
    $today_start = date('Y-m-d 00:00:00');
    $today_end   = date('Y-m-d 23:59:59');
    $where[]  = "p.entree BETWEEN ? AND ?";
    $params[] = $today_start;
    $params[] = $today_end;
    $titre = "Registre du jour — " . date('d/m/Y');
}

$sql = "SELECT p.*, u.nom as agent_nom FROM passages p LEFT JOIN users u ON p.agent_id=u.id WHERE ".implode(' AND ',$where)." ORDER BY p.entree ASC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$passages = $stmt->fetchAll();

$nbTotal    = count($passages);
$nbEmployes = count(array_filter($passages, fn($p)=>$p['type_pers']==='employe'));
$nbVisit    = count(array_filter($passages, fn($p)=>$p['type_pers']==='visiteur'));
$nbPresents = count(array_filter($passages, fn($p)=>!$p['sortie']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($titre) ?></title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap');
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'DM Sans',sans-serif;color:#111;background:#fff;font-size:13px;padding:32px}
  h1{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:#0a0e1a}
  .header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;padding-bottom:16px;border-bottom:2px solid #0a0e1a}
  .logo{font-size:10px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#00d4aa;margin-bottom:4px}
  .meta{font-size:11px;color:#666;margin-top:8px}
  .stats{display:flex;gap:24px;margin-bottom:20px;flex-wrap:wrap}
  .s{background:#f4f6f9;border-radius:8px;padding:10px 18px;text-align:center;min-width:90px}
  .s-val{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:#0a0e1a}
  .s-lbl{font-size:10px;color:#666;text-transform:uppercase;letter-spacing:1px;margin-top:2px}
  table{width:100%;border-collapse:collapse;margin-bottom:20px}
  thead{background:#0a0e1a;color:#fff}
  thead th{padding:9px 10px;text-align:left;font-size:10px;letter-spacing:1px;text-transform:uppercase;font-weight:700}
  tbody tr:nth-child(even){background:#f9fafb}
  tbody td{padding:9px 10px;border-bottom:1px solid #e5e7eb;vertical-align:middle}
  .badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600}
  .emp{background:#e0f2fe;color:#0369a1}.vis{background:#fef3c7;color:#92400e}
  .present{background:#d1fae5;color:#065f46}.sorti{background:#fee2e2;color:#991b1b}
  .footer{margin-top:16px;font-size:11px;color:#999;display:flex;justify-content:space-between;border-top:1px solid #e5e7eb;padding-top:12px}
  .no-print{margin-bottom:16px}
  @media print{.no-print{display:none!important};body{padding:16px}}
</style>
</head>
<body>

<div class="no-print" style="display:flex;gap:10px">
  <button onclick="window.print()" style="padding:10px 20px;background:#0a0e1a;color:#fff;border:none;border-radius:6px;cursor:pointer;font-family:'Syne',sans-serif;font-weight:700">🖨️ Imprimer / Enregistrer en PDF</button>
  <button onclick="window.close()" style="padding:10px 20px;background:#f3f4f6;color:#333;border:1px solid #ddd;border-radius:6px;cursor:pointer">✕ Fermer</button>
</div>

<div class="header">
  <div>
    <div class="logo">AccueilPro</div>
    <h1><?= htmlspecialchars($titre) ?></h1>
    <div class="meta">Généré le <?= date('d/m/Y à H:i:s') ?> · <?= $nbTotal ?> passage(s)</div>
  </div>
  <div style="text-align:right;font-size:11px;color:#666">
    <strong style="font-family:'Syne',sans-serif;font-size:14px"><?= date('d/m/Y') ?></strong><br>
    Registre officiel
  </div>
</div>

<div class="stats">
  <div class="s"><div class="s-val"><?= $nbTotal ?></div><div class="s-lbl">Total</div></div>
  <div class="s"><div class="s-val" style="color:#0369a1"><?= $nbEmployes ?></div><div class="s-lbl">Employés</div></div>
  <div class="s"><div class="s-val" style="color:#92400e"><?= $nbVisit ?></div><div class="s-lbl">Visiteurs</div></div>
  <div class="s"><div class="s-val" style="color:#065f46"><?= $nbPresents ?></div><div class="s-lbl">Présents</div></div>
</div>

<?php if($passages): ?>
<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Nom &amp; Prénom</th>
      <th>Type</th>
      <th>Téléphone</th>
      <th>Motif</th>
      <th>Heure d'entrée</th>
      <th>Heure de sortie</th>
      <th>Durée</th>
      <th>Statut</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($passages as $i=>$p): ?>
    <tr>
      <td style="color:#aaa"><?= $i+1 ?></td>
      <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
      <td><span class="badge <?= $p['type_pers']==='employe'?'emp':'vis' ?>"><?= $p['type_pers']==='employe'?'Employé':'Visiteur' ?></span></td>
      <td><?= htmlspecialchars($p['telephone']??'—') ?></td>
      <td><?= htmlspecialchars($p['motif']??'—') ?></td>
      <td><?= date('d/m/Y H:i:s', strtotime($p['entree'])) ?></td>
      <td><?= $p['sortie'] ? date('d/m/Y H:i:s', strtotime($p['sortie'])) : '—' ?></td>
      <td><?= formatDuree($p['duree_min']) ?></td>
      <td><span class="badge <?= $p['sortie']?'sorti':'present' ?>"><?= $p['sortie']?'Sorti':'Présent' ?></span></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
  <p style="color:#999;text-align:center;padding:40px">Aucun passage pour ces critères.</p>
<?php endif; ?>

<div class="footer">
  <span>AccueilPro — Registre des passages</span>
  <span>Document généré automatiquement le <?= date('d/m/Y à H:i') ?></span>
</div>
</body>
</html>
