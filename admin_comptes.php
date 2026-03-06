<?php
$__title = 'Admin — Comptes utilisateurs';
require_once 'includes/header.php';
requireAdmin();

$db  = getDB();
$msg = null;

// Delete user
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    if ($id != $__user['id']) {
        $db->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        $msg = ['type'=>'success','text'=>'Utilisateur supprimé.'];
    } else {
        $msg = ['type'=>'danger','text'=>'Vous ne pouvez pas supprimer votre propre compte.'];
    }
}

// Create user
if (isset($_POST['create'])) {
    $nom  = trim($_POST['new_nom'] ?? '');
    $user = trim($_POST['new_username'] ?? '');
    $pass = $_POST['new_password'] ?? '';
    $role = in_array($_POST['new_role']??'', ['admin','accueil']) ? $_POST['new_role'] : 'accueil';

    if (!$nom || !$user || !$pass) {
        $msg = ['type'=>'danger','text'=>'Tous les champs sont requis.'];
    } else {
        try {
            $db->prepare("INSERT INTO users (nom, username, password, role) VALUES (?,?,?,?)")
               ->execute([$nom, $user, password_hash($pass, PASSWORD_DEFAULT), $role]);
            $msg = ['type'=>'success','text'=>"Compte <strong>$user</strong> créé avec succès."];
        } catch (Exception $e) {
            $msg = ['type'=>'danger','text'=>'Identifiant déjà utilisé.'];
        }
    }
}

$users = $db->query("SELECT * FROM users ORDER BY id")->fetchAll();
?>
<div class="page">
  <div class="page-header">
    <h1 class="page-title">Comptes utilisateurs</h1>
    <p class="page-sub">Gérer les agents d'accueil et administrateurs</p>
  </div>

  <?php if($msg): ?>
    <div class="alert <?= $msg['type']==='success'?'alert-success':'alert-danger' ?>"><?= $msg['text'] ?></div>
  <?php endif; ?>

  <!-- Create user form -->
  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><span class="card-title">➕ Créer un compte</span></div>
    <div class="card-body">
      <form method="POST">
        <div class="form-grid" style="margin-bottom:16px">
          <div class="field">
            <label>Nom complet</label>
            <input type="text" name="new_nom" placeholder="ex: Kadiatou Barry" required>
          </div>
          <div class="field">
            <label>Identifiant</label>
            <input type="text" name="new_username" placeholder="ex: kbarry" required>
          </div>
          <div class="field">
            <label>Mot de passe</label>
            <input type="password" name="new_password" placeholder="••••••••" required>
          </div>
          <div class="field">
            <label>Rôle</label>
            <select name="new_role">
              <option value="accueil">Agent d'accueil</option>
              <option value="admin">Super Admin</option>
            </select>
          </div>
        </div>
        <button type="submit" name="create" class="btn btn-primary">Créer le compte</button>
      </form>
    </div>
  </div>

  <!-- Users list -->
  <div class="card">
    <div class="card-header"><span class="card-title">👥 Liste des comptes (<?= count($users) ?>)</span></div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Nom</th><th>Identifiant</th><th>Rôle</th><th>Créé le</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach($users as $u): ?>
          <tr>
            <td style="color:var(--muted)"><?= $u['id'] ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <div class="avatar" style="width:28px;height:28px;font-size:11px"><?= mb_substr($u['nom'],0,1) ?></div>
                <strong><?= htmlspecialchars($u['nom']) ?></strong>
              </div>
            </td>
            <td><span class="chip"><?= htmlspecialchars($u['username']) ?></span></td>
            <td>
              <?php if($u['role']==='admin'): ?>
                <span class="badge badge-employe">⭐ Super Admin</span>
              <?php else: ?>
                <span class="badge badge-visiteur">🏢 Accueil</span>
              <?php endif; ?>
            </td>
            <td style="color:var(--muted);font-size:12px"><?= $u['created_at'] ? date('d/m/Y',strtotime($u['created_at'])) : '—' ?></td>
            <td>
              <?php if($u['id'] != $__user['id']): ?>
              <form method="POST" onsubmit="return confirm('Supprimer ce compte ?')">
                <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
              </form>
              <?php else: ?>
                <span style="font-size:11px;color:var(--muted)">Vous</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
