<?php
// ============================================================
//  logout.php — Déconnexion
//  Placer à la racine : cafe_malouf_php/logout.php
// ============================================================

session_start();
session_unset();
session_destroy();

// Rediriger vers la page de login
header('Location: login.php');
exit;