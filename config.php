<?php
// ============================================================
//  config.php — Connexion à la base de données avec PDO
//  PDO = PHP Data Objects : méthode sécurisée recommandée
// ============================================================

// --- Paramètres de connexion ---
// Modifie ces valeurs selon ta configuration XAMPP
define('DB_HOST', 'localhost');   // Serveur MySQL (localhost sur XAMPP)
define('DB_NAME', 'black_coffee'); // Nom de ta base de données
define('DB_USER', 'root');         // Utilisateur MySQL (root sur XAMPP)
define('DB_PASS', '');             // Mot de passe (vide sur XAMPP par défaut)
define('DB_CHARSET', 'utf8mb4');   // Encodage pour les caractères spéciaux

// --- Fonction qui retourne la connexion PDO ---
// On utilise une fonction pour éviter les variables globales (mauvaise pratique)
function getDB(): PDO {
    // "static" = la connexion est créée une seule fois et réutilisée
    static $pdo = null;

    if ($pdo === null) {
        // DSN = Data Source Name : indique à PDO comment se connecter
        $dsn = "mysql:host=" . DB_HOST
             . ";dbname=" . DB_NAME
             . ";charset=" . DB_CHARSET;

        // Options PDO pour un comportement sécurisé et pratique
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Lancer une exception si erreur SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Retourner les résultats en tableau associatif
            PDO::ATTR_EMULATE_PREPARES   => false,                    // Utiliser les vrais prepared statements
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En production, ne jamais afficher le message d'erreur exact
            // Ici on le montre pour faciliter le développement
            die("❌ Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    return $pdo;
}
