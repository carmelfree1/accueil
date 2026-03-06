<?php
$__title = 'Enregistrement';
require_once 'includes/header.php';

$db = getDB();
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $tel      = trim($_POST['telephone'] ?? '');
    $motif    = trim($_POST['motif'] ?? '');
    $type     = in_array($_POST['type_pers']??'', ['employe','visiteur']) ? $_POST['type_pers'] : 'visiteur';
    $action   = $_POST['action'] ?? 'entree';

    if (!$nom) {
        $msg = ['type'=>'danger','text'=>'Le nom est obligatoire.'];
    } else {
        $today_start = date('Y-m-d 00:00:00');
        $today_end   = date('Y-m-d 23:59:59');

        if ($action === 'sortie') {
            // Find open passage for today
            $stmt = $db->prepare("SELECT id FROM passages WHERE nom = ? AND sortie IS NULL AND entree BETWEEN ? AND ? ORDER BY entree DESC LIMIT 1");
            $stmt->execute([$nom, $today_start, $today_end]);
            $rec = $stmt->fetch();

            if ($rec) {
                $now = date('Y-m-d H:i:s');
                // Calc duration
                $st = $db->prepare("SELECT entree FROM passages WHERE id=?");
                $st->execute([$rec['id']]);
                $entreeTime = $st->fetchColumn();
                $duree = (int) round((strtotime($now) - strtotime($entreeTime)) / 60);

                $up = $db->prepare("UPDATE passages SET sortie=?, duree_min=? WHERE id=?");
                $up->execute([$now, $duree, $rec['id']]);
                $msg = ['type'=>'exit','text'=>"Sortie enregistrée pour <strong>".htmlspecialchars($nom)."</strong> à ".date('H:i:s')." — Durée : ".formatDuree($duree)];
            } else {
                $msg = ['type'=>'warning','text'=>"Aucune entrée ouverte trouvée pour <strong>".htmlspecialchars($nom)."</strong> aujourd'hui."];
            }
        } else {
            // Entry
            $ins = $db->prepare("INSERT INTO passages (nom, telephone, motif, type_pers, entree, agent_id) VALUES (?,?,?,?,datetime('now','localtime'),?)");
            $ins->execute([$nom, $tel, $motif, $type, $__user['id']]);
            $msg = ['type'=>'success','text'=>"Entrée enregistrée pour <strong>".htmlspecialchars($nom)."</strong> (".($type==='employe'?'Employé':'Visiteur').") à ".date('H:i:s')];
        }
    }
}

// Check if person is inside today (for smart toggle)
$openPassage = null;
if (!empty($_GET['nom'])) {
    $today_start = date('Y-m-d 00:00:00');
    $today_end   = date('Y-m-d 23:59:59');
    $st = $db->prepare("SELECT * FROM passages WHERE nom=? AND sortie IS NULL AND entree BETWEEN ? AND ? LIMIT 1");
    $st->execute([trim($_GET['nom']), $today_start, $today_end]);
    $openPassage = $st->fetch();
}
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Enregistrement</h1>
    <p class="page-sub">Saisir les informations de la personne</p>
  </div>

  <?php if($msg): ?>
    <?php
    $cls = match($msg['type']) {
        'success' => 'alert-success', 'exit' => 'alert-danger',
        'warning' => 'alert-warning', default => 'alert-danger'
    };
    $icon = match($msg['type']) { 'success'=>'✅', 'exit'=>'🚪', 'warning'=>'⚠️', default=>'❌' };
    ?>
    <div class="alert <?= $cls ?>"><?= $icon ?> <?= $msg['text'] ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      <span class="card-title">✍️ Nouveau passage</span>
      <small style="color:var(--muted);font-size:12px">Heure enregistrée automatiquement</small>
    </div>
    <div class="card-body">
      <form method="POST" id="regForm">
        <!-- Type selector -->
        <div class="field span2" style="margin-bottom:20px">
          <label>Type de personne</label>
          <div class="type-selector">
            <div class="type-opt">
              <input type="radio" name="type_pers" id="t_employe" value="employe" checked>
              <label for="t_employe"><span class="ti">👷</span>Employé</label>
            </div>
            <div class="type-opt">
              <input type="radio" name="type_pers" id="t_visiteur" value="visiteur">
              <label for="t_visiteur"><span class="ti">🧑‍💼</span>Visiteur</label>
            </div>
          </div>
        </div>

        <div class="form-grid" style="margin-bottom:20px">
          <div class="field span2">
            <label>Nom &amp; Prénom *</label>
            <input type="text" name="nom" id="nomInput" placeholder="ex: Amadou Bah" required
                   value="<?= htmlspecialchars($_GET['nom']??'') ?>">
          </div>
          <div class="field">
            <label>Numéro de téléphone</label>
            <input type="tel" name="telephone" placeholder="ex: 620 00 00 00">
          </div>
          <div class="field">
            <label>Motif</label>
            <input type="text" name="motif" placeholder="ex: Réunion, Livraison…">
          </div>
        </div>

        <!-- Smart info banner -->
        <div id="infoBanner" style="display:none;padding:12px 16px;background:var(--card);border-radius:8px;font-size:13px;color:var(--muted);margin-bottom:16px;border:1px solid var(--border)"></div>

        <!-- Action buttons -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <button type="submit" name="action" value="entree" class="btn btn-entry btn-block">
            ✅ Enregistrer l'Entrée
          </button>
          <button type="submit" name="action" value="sortie" class="btn btn-exit btn-block">
            🚪 Enregistrer la Sortie
          </button>
        </div>
      </form>
    </div>
  </div>

  <p style="font-size:12px;color:var(--muted);text-align:center">
    L'heure est capturée automatiquement au moment de la validation
  </p>
</div>

<script>
const nomInput = document.getElementById('nomInput');
const banner   = document.getElementById('infoBanner');

nomInput.addEventListener('input', async function() {
  const nom = this.value.trim();
  if (nom.length < 2) { banner.style.display='none'; return; }

  const res = await fetch('api_check.php?nom=' + encodeURIComponent(nom));
  const data = await res.json();

  if (data.open) {
    banner.innerHTML = '⚠️ <strong style="color:var(--warning)">' + nom + '</strong> est déjà enregistré·e (entrée à ' + data.entree + '). Le bouton <strong>Sortie</strong> enregistrera sa sortie.';
    banner.style.display = 'flex';
    banner.style.gap = '8px';
  } else {
    banner.innerHTML = 'ℹ️ Nouvelle <strong style="color:var(--accent)">entrée</strong> pour ' + nom + '. L\'heure sera enregistrée automatiquement.';
    banner.style.display = 'flex';
  }
});
</script>
<?php require_once 'includes/footer.php'; ?>
