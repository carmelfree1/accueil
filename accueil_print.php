<?php
// Accueil print = admin_print.php (filtered to today only by auth logic)
require_once 'includes/auth.php';
requireLogin();
header('Location: admin_print.php');
exit;
