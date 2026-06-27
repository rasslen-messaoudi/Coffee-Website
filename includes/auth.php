if (session_status() === PHP_SESSION_NONE) {
session_start();
}

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
// Sauvegarder la page demandée pour rediriger après connexion
$redirect = $_SERVER['REQUEST_URI'] ?? '';
header('Location: /cafe_malouf_php/login.php');
exit;
}

// Timeout de session : déconnexion automatique après 2h d'inactivité
$timeout = 2 * 60 * 60; // 2 heures en secondes
if (isset($_SESSION['admin_logged_at']) && (time() - $_SESSION['admin_logged_at']) > $timeout) {
session_unset();
session_destroy();
header('Location: /cafe_malouf_php/login.php?timeout=1');
exit;
}

// Rafraîchir le timestamp d'activité
$_SESSION['admin_logged_at'] = time();