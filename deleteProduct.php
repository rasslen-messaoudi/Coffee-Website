<?php
// ============================================================
//  api/deleteProduct.php — Supprimer un produit
//  Appel : POST /api/deleteProduct.php
//  Body  : { "id": 5 }
// ============================================================

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

require_once '../config/config.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
if (empty($data)) $data = $_POST;

// ===== VALIDATION =====
if (empty($data['id']) || !is_numeric($data['id'])) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'L\'ID du produit est obligatoire.']);
    exit;
}

$id = (int) $data['id']; // Cast en int = protection contre les injections

// ===== SUPPRESSION =====
try {
    $db = getDB();

    // Vérifier que le produit existe
    $check = $db->prepare("SELECT id, nom FROM produits WHERE id = :id");
    $check->execute([':id' => $id]);
    $produit = $check->fetch();

    if (!$produit) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produit introuvable.']);
        exit;
    }

    // Supprimer le produit (les commande_items liés ont ON DELETE RESTRICT
    // donc si le produit est dans des commandes, la suppression échouera)
    $stmt = $db->prepare("DELETE FROM produits WHERE id = :id");
    $stmt->execute([':id' => $id]);

    echo json_encode([
        'success' => true,
        'message' => "Produit \"{$produit['nom']}\" supprimé avec succès.",
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    // Si erreur de clé étrangère (produit dans des commandes)
    if ($e->getCode() === '23000') {
        echo json_encode([
            'success' => false,
            'message' => 'Impossible de supprimer : ce produit est lié à des commandes existantes.',
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression.']);
    }
}
