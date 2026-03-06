<?php
require_once 'includes/auth.php';
requireLogin();

header('Content-Type: application/json');
$nom = trim($_GET['nom'] ?? '');
if (!$nom) { echo json_encode(['open'=>false]); exit; }

$db = getDB();
$today_start = date('Y-m-d 00:00:00');
$today_end   = date('Y-m-d 23:59:59');

$stmt = $db->prepare("SELECT * FROM passages WHERE nom=? AND sortie IS NULL AND entree BETWEEN ? AND ? LIMIT 1");
$stmt->execute([$nom, $today_start, $today_end]);
$rec = $stmt->fetch();

if ($rec) {
    echo json_encode(['open'=>true, 'entree'=>date('H:i', strtotime($rec['entree'])), 'type'=>$rec['type_pers']]);
} else {
    echo json_encode(['open'=>false]);
}
