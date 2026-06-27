<?php
// ============================================================
//  api/getCategories.php — Retourne toutes les catégories
//  Appel : GET /api/getCategories.php
// ============================================================

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

require_once '../config/config.php';

try {
    $db   = getDB();
    $stmt = $db->prepare("
        SELECT c.*, COUNT(p.id) AS nb_produits
        FROM categories c
        LEFT JOIN produits p ON c.id = p.categorie_id AND p.disponible = 1
        GROUP BY c.id
        ORDER BY c.id ASC
    ");
    $stmt->execute();
    $categories = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'count'   => count($categories),
        'data'    => $categories,
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}
