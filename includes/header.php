<?php
require_once __DIR__ . '/auth.php';
$__user = requireLogin();
$__page = $__page ?? '';
$__isAdmin = isAdmin();

$navAdmin = [
    ['href'=>'admin.php',         'icon'=>'📊','label'=>'Tableau de bord'],
    ['href'=>'admin_liste.php',   'icon'=>'📋','label'=>'Tous les passages'],
    ['href'=>'admin_filtres.php', 'icon'=>'🔍','label'=>'Recherche & filtres'],
    ['href'=>'admin_comptes.php', 'icon'=>'👥','label'=>'Comptes utilisateurs'],
    ['href'=>'admin_print.php',   'icon'=>'🖨️','label'=>'Imprimer registre','target'=>'_blank'],
];
$navAccueil = [
    ['href'=>'accueil.php',          'icon'=>'🏠','label'=>'Accueil'],
    ['href'=>'accueil_enregistrer.php','icon'=>'✍️','label'=>'Enregistrer'],
    ['href'=>'accueil_jour.php',     'icon'=>'📅','label'=>"Passages du jour"],
    ['href'=>'accueil_print.php',    'icon'=>'🖨️','label'=>'Imprimer journée','target'=>'_blank'],
];
$nav = $__isAdmin ? $navAdmin : $navAccueil;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AccueilPro — <?= htmlspecialchars($__title ?? 'Registre') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0a0e1a;--surface:#111827;--card:#16213e;--border:#1e2d4a;
  --accent:#00d4aa;--accent2:#ff6b35;--text:#e8edf5;--muted:#6b7fa3;
  --danger:#ff4757;--safe:#00d4aa;--warning:#ffa502;--r:12px;
}
body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;min-height:100vh;display:flex}
h1,h2,h3,h4,th,.syne{font-family:'Syne',sans-serif}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:var(--bg)}::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}

/* ── sidebar ── */
.sidebar{width:240px;flex-shrink:0;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;padding:24px 0;position:sticky;top:0;height:100vh;overflow-y:auto}
.logo{padding:0 24px 28px;font-size:11px;font-weight:700;letter-spacing:3px;color:var(--accent);text-transform:uppercase;font-family:'Syne',sans-serif}
.logo span{display:block;font-size:18px;font-weight:800;color:var(--text);letter-spacing:0;margin-top:2px}
.nav-label{font-size:10px;font-weight:700;letter-spacing:2px;color:var(--muted);text-transform:uppercase;padding:0 24px;margin-bottom:6px;margin-top:8px}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 12px;margin:0 12px;border-radius:8px;text-decoration:none;font-size:14px;color:var(--muted);transition:all .15s}
.nav-item:hover{background:var(--card);color:var(--text)}
.nav-item.active{background:linear-gradient(135deg,#00d4aa18,#00d4aa08);color:var(--accent);border:1px solid #00d4aa20}
.nav-icon{width:18px;text-align:center;font-size:15px}
.sidebar-footer{margin-top:auto;padding:16px 12px;border-top:1px solid var(--border)}
.user-chip{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;background:var(--card)}
.avatar{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#00a07a);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#0a0e1a;flex-shrink:0}
.user-name{font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.user-role{font-size:11px;color:var(--muted)}
.btn-logout{display:block;width:100%;margin-top:8px;padding:9px;background:transparent;border:1px solid var(--border);border-radius:8px;color:var(--muted);cursor:pointer;font-family:'Syne',sans-serif;font-weight:700;font-size:12px;letter-spacing:.5px;transition:all .15s;text-align:center;text-decoration:none}
.btn-logout:hover{border-color:var(--danger);color:var(--danger)}

/* ── main ── */
main{flex:1;overflow-y:auto}
.page{padding:32px;max-width:1200px;margin:0 auto;width:100%}
.page-header{margin-bottom:28px}
.page-title{font-size:28px;font-weight:800}
.page-sub{color:var(--muted);font-size:14px;margin-top:4px}

/* ── stats ── */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin-bottom:28px}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:20px;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--c,var(--accent))}
.stat-label{font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:8px}
.stat-value{font-family:'Syne',sans-serif;font-size:36px;font-weight:800;line-height:1;color:var(--c,var(--accent))}
.stat-icon{position:absolute;top:14px;right:14px;font-size:22px;opacity:.12}

/* ── forms ── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);margin-bottom:24px}
.card-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.card-title{font-family:'Syne',sans-serif;font-weight:700;font-size:15px}
.card-body{padding:24px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.span2{grid-column:1/-1}
.field{display:flex;flex-direction:column;gap:6px}
.field label{font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--muted)}
.field input,.field select,.field textarea{padding:11px 14px;background:var(--card);border:1px solid var(--border);border-radius:8px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s;width:100%}
.field input:focus,.field select:focus{border-color:var(--accent);box-shadow:0 0 0 3px #00d4aa15}

/* ── buttons ── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 22px;border-radius:8px;font-family:'Syne',sans-serif;font-weight:700;font-size:13px;letter-spacing:.5px;cursor:pointer;border:none;transition:all .2s;text-decoration:none}
.btn-primary{background:var(--accent);color:#0a0e1a}.btn-primary:hover{background:#00efc0;box-shadow:0 0 20px #00d4aa35;transform:translateY(-1px)}
.btn-danger{background:var(--danger);color:#fff}.btn-danger:hover{background:#ff6b6b;box-shadow:0 0 20px #ff475735}
.btn-warning{background:var(--warning);color:#0a0e1a}.btn-warning:hover{background:#ffb830}
.btn-ghost{background:transparent;color:var(--muted);border:1px solid var(--border)}.btn-ghost:hover{border-color:var(--accent);color:var(--accent)}
.btn-sm{padding:7px 14px;font-size:11px;border-radius:6px}
.btn-block{width:100%}
.btn-entry{background:linear-gradient(135deg,#00d4aa,#00a07a);color:#0a0e1a;padding:14px;font-size:15px;box-shadow:0 6px 20px #00d4aa25}
.btn-entry:hover{transform:translateY(-2px);box-shadow:0 10px 28px #00d4aa35}
.btn-exit{background:linear-gradient(135deg,#ff4757,#cc2b3a);color:#fff;padding:14px;font-size:15px;box-shadow:0 6px 20px #ff475725}
.btn-exit:hover{transform:translateY(-2px);box-shadow:0 10px 28px #ff475735}

/* ── alerts ── */
.alert{padding:14px 18px;border-radius:8px;font-size:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px}
.alert-success{background:#00d4aa18;border:1px solid #00d4aa35;color:var(--safe)}
.alert-danger{background:#ff475718;border:1px solid #ff475735;color:var(--danger)}
.alert-warning{background:#ffa50218;border:1px solid #ffa50235;color:var(--warning)}
.alert-info{background:#00a0cc18;border:1px solid #00a0cc35;color:#00c4f0}

/* ── table ── */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead tr{border-bottom:1px solid var(--border)}
thead th{padding:11px 14px;text-align:left;font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted)}
tbody tr{border-bottom:1px solid #1e2d4a40;transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:#ffffff04}
tbody td{padding:13px 14px;font-size:13px;vertical-align:middle}

/* ── badges ── */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;letter-spacing:.3px}
.badge-employe{background:#00a0cc18;color:#00c4f0;border:1px solid #00a0cc30}
.badge-visiteur{background:#ffa50218;color:var(--warning);border:1px solid #ffa50230}
.badge-present{background:#00d4aa18;color:var(--safe);border:1px solid #00d4aa30}
.badge-sorti{background:#ff475718;color:var(--danger);border:1px solid #ff475730}
.dot{width:5px;height:5px;border-radius:50%;background:currentColor;display:inline-block}

/* ── filters ── */
.filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px}
.f-input{padding:9px 13px;background:var(--surface);border:1px solid var(--border);border-radius:8px;color:var(--text);font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s}
.f-input:focus{border-color:var(--accent)}

/* ── clock ── */
.clock-wrap{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:24px 28px;margin-bottom:24px;position:relative;overflow:hidden}
.clock-wrap::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--accent),#00a0cc)}
.live-clock{font-family:'Syne',sans-serif;font-size:44px;font-weight:800;background:linear-gradient(135deg,var(--accent),#00a0cc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;line-height:1;letter-spacing:-1px}
.live-date{font-size:14px;color:var(--muted);margin-top:4px}

/* ── section title ── */
.section-title{font-family:'Syne',sans-serif;font-weight:700;font-size:14px;margin-bottom:14px;display:flex;align-items:center;gap:8px;color:var(--text)}
.section-title::before{content:'';width:4px;height:18px;background:var(--accent);border-radius:2px}

/* ── chips ── */
.chip{display:inline-block;padding:2px 9px;border-radius:20px;font-size:11px;background:var(--card);color:var(--muted);border:1px solid var(--border)}

/* ── type selector ── */
.type-selector{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:0}
.type-opt{position:relative}
.type-opt input{position:absolute;opacity:0;pointer-events:none}
.type-opt label{display:flex;flex-direction:column;align-items:center;gap:6px;padding:16px;border:2px solid var(--border);border-radius:10px;cursor:pointer;transition:all .2s;background:var(--card);font-size:13px;font-weight:500;color:var(--muted)}
.type-opt label span.ti{font-size:28px}
.type-opt input:checked + label{border-color:var(--accent);color:var(--accent);background:#00d4aa0a}

/* ── present card ── */
.present-item{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--surface);border:1px solid var(--border);border-radius:10px;margin-bottom:10px}
.pi-name{font-weight:500;font-size:14px}
.pi-meta{font-size:11px;color:var(--muted);margin-top:2px}
.pi-time{font-family:'Syne',sans-serif;font-size:13px;color:var(--accent);font-weight:700}

/* ── mobile ── */
.mob-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--surface);border-top:1px solid var(--border);padding:8px 0 12px;z-index:200;justify-content:space-around}
.mob-btn{display:flex;flex-direction:column;align-items:center;gap:3px;background:none;border:none;color:var(--muted);cursor:pointer;font-size:9px;font-family:'DM Sans',sans-serif;text-decoration:none;padding:0 6px}
.mob-btn.active{color:var(--accent)}
.mob-icon{font-size:20px}
@media(max-width:768px){
  .sidebar{display:none}
  .mob-nav{display:flex}
  .page{padding:18px 14px 80px}
  .form-grid{grid-template-columns:1fr}
  .stats-grid{grid-template-columns:1fr 1fr}
  .live-clock{font-size:32px}
  .filters{flex-direction:column}
  .f-input{width:100%}
  .type-selector{grid-template-columns:1fr 1fr}
}
.empty{text-align:center;padding:40px;color:var(--muted)}
.empty-icon{font-size:40px;opacity:.3;margin-bottom:12px}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">AccueilPro<span>Registre</span></div>
  <div class="nav-label">Navigation</div>
  <?php foreach($nav as $n): $active = basename($_SERVER['PHP_SELF'])==basename($n['href']) ? 'active' : ''; ?>
    <a href="<?= $n['href'] ?>" class="nav-item <?= $active ?>" <?= isset($n['target']) ? 'target="'.$n['target'].'"' : '' ?>>
      <span class="nav-icon"><?= $n['icon'] ?></span><?= $n['label'] ?>
    </a>
  <?php endforeach; ?>
  <div class="sidebar-footer">
    <div class="user-chip">
      <div class="avatar"><?= mb_substr($__user['nom'], 0, 1) ?></div>
      <div>
        <div class="user-name"><?= htmlspecialchars($__user['nom']) ?></div>
        <div class="user-role"><?= $__user['role']==='admin'?'Super Admin':'Agent d\'accueil' ?></div>
      </div>
    </div>
    <a href="logout.php" class="btn-logout">🚪 Déconnexion</a>
  </div>
</aside>

<!-- MOBILE NAV -->
<nav class="mob-nav">
  <?php foreach(array_slice($nav,0,4) as $n): $a=basename($_SERVER['PHP_SELF'])==basename($n['href'])?'active':''; ?>
    <a href="<?= $n['href'] ?>" class="mob-btn <?= $a ?>" <?= isset($n['target'])?'target="'.$n['target'].'"':'' ?>>
      <span class="mob-icon"><?= $n['icon'] ?></span><?= $n['label'] ?>
    </a>
  <?php endforeach; ?>
  <a href="logout.php" class="mob-btn"><span class="mob-icon">🚪</span>Quitter</a>
</nav>

<main>
