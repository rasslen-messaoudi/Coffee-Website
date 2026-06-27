<?php
// ============================================================
//  api/updateProduct.php — Modifier un produit
//  Appel : POST /api/updateProduct.php
//  Body  : { "id": 5, "nom": "...", "prix": 4.5, ... }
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
$errors = [];

if (empty($data['id']) || !is_numeric($data['id'])) {
    $errors[] = 'L\'ID du produit est obligatoire.';
}
if (empty($data['nom']) || strlen(trim($data['nom'])) < 2) {
    $errors[] = 'Le nom est obligatoire.';
}
if (!isset($data['prix']) || !is_numeric($data['prix']) || $data['prix'] < 0) {
    $errors[] = 'Le prix doit être un nombre positif.';
}
if (empty($data['categorie_id']) || !is_numeric($data['categorie_id'])) {
    $errors[] = 'La catégorie est obligatoire.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// ===== MISE À JOUR =====
try {
    $db   = getDB();

    // Vérifier que le produit existe avant de le modifier
    $check = $db->prepare("SELECT id FROM produits WHERE id = :id");
    $check->execute([':id' => (int) $data['id']]);
    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produit introuvable.']);
        exit;
    }

    $stmt = $db->prepare("
        UPDATE produits
        SET categorie_id = :categorie_id,
            nom          = :nom,
            description  = :description,
            prix         = :prix,
            disponible   = :disponible
        WHERE id = :id
    ");

    $stmt->execute([
        ':id'           => (int) $data['id'],
        ':categorie_id' => (int) $data['categorie_id'],
        ':nom'          => trim($data['nom']),
        ':description'  => trim($data['description'] ?? ''),
        ':prix'         => (float) $data['prix'],
        ':disponible'   => isset($data['disponible']) ? (int) $data['disponible'] : 1,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Produit modifié avec succès.',
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification.']);
}
