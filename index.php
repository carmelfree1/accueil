<?php
require_once 'includes/auth.php';

// Already logged in → redirect
if (currentUser()) {
    header('Location: ' . (isAdmin() ? 'admin.php' : 'accueil.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header('Location: ' . (isAdmin() ? 'admin.php' : 'accueil.php'));
        exit;
    }
    $error = 'Identifiants incorrects. Veuillez réessayer.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AccueilPro — Connexion</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#0a0e1a;--surface:#111827;--card:#16213e;--border:#1e2d4a;--accent:#00d4aa;--text:#e8edf5;--muted:#6b7fa3;--danger:#ff4757;--r:12px}
body{min-height:100vh;background:radial-gradient(ellipse 80% 60% at 50% 0%,#00d4aa18 0%,transparent 70%),radial-gradient(ellipse 60% 40% at 80% 100%,#ff6b3510 0%,transparent 60%),var(--bg);display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif;color:var(--text)}
.box{width:100%;max-width:420px;padding:48px 40px;background:var(--surface);border:1px solid var(--border);border-radius:20px;box-shadow:0 0 60px #00d4aa0a,0 32px 64px #00000060}
.logo{font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:3px;color:var(--accent);text-transform:uppercase;margin-bottom:28px}
h1{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;margin-bottom:4px}
.sub{color:var(--muted);font-size:14px;margin-bottom:32px}
.field{margin-bottom:18px}
.field label{display:block;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
.field input{width:100%;padding:12px 15px;background:var(--card);border:1px solid var(--border);border-radius:var(--r);color:var(--text);font-family:'DM Sans',sans-serif;font-size:15px;outline:none;transition:border-color .2s,box-shadow .2s}
.field input:focus{border-color:var(--accent);box-shadow:0 0 0 3px #00d4aa18}
.btn{width:100%;padding:13px;background:var(--accent);color:#0a0e1a;border:none;border-radius:var(--r);font-family:'Syne',sans-serif;font-weight:700;font-size:14px;cursor:pointer;margin-top:8px;transition:all .2s}
.btn:hover{background:#00efc0;box-shadow:0 0 20px #00d4aa40;transform:translateY(-1px)}
.error{background:#ff475718;border:1px solid #ff475740;color:var(--danger);border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:16px}
.hint{margin-top:24px;font-size:11px;color:var(--muted);text-align:center;line-height:1.8}
</style>
</head>
<body>
<div class="box">
  <div class="logo">AccueilPro</div>
  <h1>Connexion</h1>
  <p class="sub">Gestion des entrées &amp; sorties</p>

  <?php if($error): ?><div class="error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="field">
      <label>Identifiant</label>
      <input type="text" name="username" placeholder="ex: accueil" required autofocus>
    </div>
    <div class="field">
      <label>Mot de passe</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn">Se connecter →</button>
  </form>

  <p class="hint">
    <strong>Admin :</strong> admin / admin123<br>
    <strong>Accueil :</strong> accueil / accueil123
  </p>
</div>
</body>
</html>
