<?php
// ============================================================
//  api/addProduct.php — Ajouter un produit (admin)
//  Appel : POST /api/addProduct.php
//  Body JSON : { "nom": "...", "prix": 3.5, "categorie_id": 1, ... }
// ============================================================

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Refuser tout ce qui n'est pas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée. Utilisez POST.']);
    exit;
}

require_once '../config/config.php';

// Lire le corps de la requête (JSON envoyé par fetch())
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true); // true = tableau associatif

// Fallback : si les données viennent d'un formulaire HTML (pas JSON)
if (empty($data)) {
    $data = $_POST;
}

// ===== VALIDATION =====
$errors = [];

if (empty($data['nom']) || strlen(trim($data['nom'])) < 2) {
    $errors[] = 'Le nom est obligatoire (min 2 caractères).';
}

if (!isset($data['prix']) || !is_numeric($data['prix']) || $data['prix'] < 0) {
    $errors[] = 'Le prix doit être un nombre positif.';
}

if (empty($data['categorie_id']) || !is_numeric($data['categorie_id'])) {
    $errors[] = 'La catégorie est obligatoire.';
}

if (!empty($errors)) {
    http_response_code(422); // 422 = Unprocessable Entity (données invalides)
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// ===== INSERTION EN BASE =====
try {
    $db   = getDB();
    $stmt = $db->prepare("
        INSERT INTO produits (categorie_id, nom, description, prix, image, disponible)
        VALUES (:categorie_id, :nom, :description, :prix, :image, :disponible)
    ");

    $stmt->execute([
        ':categorie_id' => (int) $data['categorie_id'],
        ':nom'          => trim($data['nom']),
        ':description'  => trim($data['description'] ?? ''),
        ':prix'         => (float) $data['prix'],
        ':image'        => trim($data['image'] ?? ''),
        ':disponible'   => isset($data['disponible']) ? (int) $data['disponible'] : 1,
    ]);

    // lastInsertId() retourne l'ID du produit qu'on vient de créer
    $newId = $db->lastInsertId();

    http_response_code(201); // 201 = Created
    echo json_encode([
        'success' => true,
        'message' => 'Produit ajouté avec succès.',
        'id'      => $newId,
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout.']);
}
