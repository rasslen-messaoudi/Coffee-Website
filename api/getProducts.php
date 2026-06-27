<?php
// ============================================================
//  api/getProducts.php — Retourne les produits en JSON
//  Appel : GET /api/getProducts.php
//          GET /api/getProducts.php?categorie_id=1
//          GET /api/getProducts.php?categorie=cafes-chauds
// ============================================================

// Dire au navigateur que la réponse est du JSON
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *'); // Permet les appels depuis fetch()

// Chemin vers config.php (on est dans /api/, donc on remonte d'un niveau)
require_once '../config/config.php';

try {
    $db = getDB();

    // Construction dynamique de la requête selon les paramètres GET
    $sql    = "SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
               FROM produits p
               JOIN categories c ON p.categorie_id = c.id
               WHERE p.disponible = 1";
    $params = [];

    // Filtre optionnel par ID de catégorie
    if (!empty($_GET['categorie_id'])) {
        $sql .= " AND p.categorie_id = :categorie_id";
        $params[':categorie_id'] = (int) $_GET['categorie_id']; // cast en int = protection injection
    }

    // Filtre optionnel par slug de catégorie
    if (!empty($_GET['categorie'])) {
        $sql .= " AND c.slug = :slug";
        $params[':slug'] = trim($_GET['categorie']);
    }

    $sql .= " ORDER BY c.id ASC, p.nom ASC";

    $stmt = $db->prepare($sql);  // Prepared statement = protection SQL Injection
    $stmt->execute($params);
    $produits = $stmt->fetchAll();

    // Répondre avec succès
    echo json_encode([
        'success' => true,
        'count'   => count($produits),
        'data'    => $produits,
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500); // Code HTTP 500 = erreur serveur
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur',
        // En production, ne pas exposer $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
