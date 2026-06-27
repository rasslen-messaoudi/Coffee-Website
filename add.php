<?php
// ============================================================
//  admin/add.php — Formulaire d'ajout d'un produit
// ============================================================

require_once '../config/config.php';

$errors  = [];
$success = false;
$form    = ['nom' => '', 'description' => '', 'prix' => '', 'categorie_id' => '', 'disponible' => 1];

// Récupérer les catégories pour le <select>
try {
    $db         = getDB();
    $stmt_cats  = $db->prepare("SELECT id, nom FROM categories ORDER BY nom ASC");
    $stmt_cats->execute();
    $categories = $stmt_cats->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

// ===== TRAITEMENT DU FORMULAIRE =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer et nettoyer
    $form['nom']          = trim($_POST['nom'] ?? '');
    $form['description']  = trim($_POST['description'] ?? '');
    $form['prix']         = trim($_POST['prix'] ?? '');
    $form['categorie_id'] = (int) ($_POST['categorie_id'] ?? 0);
    $form['disponible']   = isset($_POST['disponible']) ? 1 : 0;

    // Valider
    if (strlen($form['nom']) < 2)   $errors['nom']   = 'Nom trop court (min 2 caractères).';
    if (!is_numeric($form['prix']) || $form['prix'] < 0) $errors['prix'] = 'Prix invalide.';
    if ($form['categorie_id'] <= 0) $errors['categorie_id'] = 'Sélectionnez une catégorie.';

    // Gestion de l'image uploadée
    $image_path = '';
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp']; // Extensions autorisées
        $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors['image'] = 'Format non autorisé. Utilisez JPG, PNG ou WEBP.';
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $errors['image'] = 'Image trop grande (max 2 Mo).';
        } else {
            // Créer un nom unique pour éviter les conflits de fichiers
            $nom_fichier = uniqid('prod_', true) . '.' . $ext;
            $dest        = '../uploads/images/' . $nom_fichier;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                $image_path = 'uploads/images/' . $nom_fichier;
            } else {
                $errors['image'] = 'Erreur lors de l\'upload. Vérifiez les permissions du dossier.';
            }
        }
    }

    // Insérer si pas d'erreurs
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("
                INSERT INTO produits (categorie_id, nom, description, prix, image, disponible)
                VALUES (:categorie_id, :nom, :description, :prix, :image, :disponible)
            ");
            $stmt->execute([
                ':categorie_id' => $form['categorie_id'],
                ':nom'          => $form['nom'],
                ':description'  => $form['description'],
                ':prix'         => (float) $form['prix'],
                ':image'        => $image_path,
                ':disponible'   => $form['disponible'],
            ]);

            $success = true;
            $form    = ['nom' => '', 'description' => '', 'prix' => '', 'categorie_id' => '', 'disponible' => 1];

        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de l\'enregistrement.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #F5F5F5; color: #333; }
        .sidebar { width: 240px; position: fixed; top: 0; left: 0; height: 100vh; background: linear-gradient(180deg, #3E2723, #2C1810); padding: 2rem 1.5rem; color: #FFF8F0; }
        .sidebar-logo { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #A67C52; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255,248,240,0.1); }
        .sidebar-logo span { display: block; font-size: 0.8rem; color: #BCAAA4; font-family: 'Poppins', sans-serif; }
        .sidebar-nav { list-style: none; }
        .sidebar-nav a { display: flex; align-items: center; gap: 0.8rem; color: #BCAAA4; text-decoration: none; padding: 0.8rem 1rem; border-radius: 10px; font-size: 0.95rem; transition: all 0.3s; }
        .sidebar-nav a:hover, .sidebar-nav a.actif { background: rgba(166,124,82,0.3); color: #FFF8F0; }
        .main { margin-left: 240px; padding: 2rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h1 { font-size: 1.8rem; color: #3E2723; font-family: 'Playfair Display', serif; }
        .form-card { background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.06); max-width: 700px; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; color: #5D4037; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem; }
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group textarea,
        .form-group select {
            width: 100%; padding: 0.9rem 1.1rem;
            border: 2px solid #EFEBE9; border-radius: 10px;
            font-family: 'Poppins', sans-serif; font-size: 0.95rem;
            transition: border-color 0.3s; background: white; color: #333;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none; border-color: #A67C52; box-shadow: 0 0 0 3px rgba(166,124,82,0.1);
        }
        .form-group input.erreur, .form-group textarea.erreur, .form-group select.erreur { border-color: #E53935; }
        .form-group textarea { min-height: 120px; resize: vertical; }
        .msg-erreur { color: #C62828; font-size: 0.85rem; margin-top: 0.3rem; }
        .checkbox-group { display: flex; align-items: center; gap: 0.7rem; }
        .checkbox-group input { width: auto; accent-color: #A67C52; }
        .alerte { padding: 1rem 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.8rem; }
        .alerte-succes { background: #E8F5E9; color: #1B5E20; }
        .alerte-erreur { background: #FFEBEE; color: #B71C1C; }
        .btn-submit {
            background: linear-gradient(135deg, #A67C52, #8B6F47);
            color: white; padding: 0.9rem 2.5rem; border: none;
            border-radius: 10px; font-size: 1rem; font-weight: 600;
            font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s;
        }
        .btn-submit:hover { background: linear-gradient(135deg, #8B6F47, #6D4C41); transform: translateY(-2px); }
        .btn-annuler { display: inline-block; color: #795548; text-decoration: none; padding: 0.9rem 2rem; margin-left: 1rem; font-size: 0.95rem; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-logo">☕ Black Coffee<span>Administration</span></div>
        <ul class="sidebar-nav">
            <li><a href="index.php">📋 Produits</a></li>
            <li><a href="add.php" class="actif">➕ Ajouter produit</a></li>
            <li><a href="../accueil.php" target="_blank">🌐 Voir le site</a></li>
        </ul>
    </aside>

    <main class="main">
        <div class="page-header">
            <h1>Ajouter un produit</h1>
        </div>

        <?php if ($success): ?>
            <div class="alerte alerte-succes">✓ Produit ajouté avec succès ! <a href="index.php" style="color:#1B5E20;">← Retour à la liste</a></div>
        <?php endif; ?>
        <?php if (!empty($errors['general'])): ?>
            <div class="alerte alerte-erreur">✗ <?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <!-- enctype="multipart/form-data" obligatoire pour l'upload de fichier -->
            <form method="POST" action="add.php" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="nom">Nom du produit *</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($form['nom']) ?>" class="<?= isset($errors['nom']) ? 'erreur' : '' ?>" placeholder="Ex: Espresso, Cappuccino..." required>
                    <?php if (isset($errors['nom'])): ?><div class="msg-erreur">⚠ <?= $errors['nom'] ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Décrivez le produit..."><?= htmlspecialchars($form['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="prix">Prix (DT) *</label>
                    <input type="number" id="prix" name="prix" value="<?= htmlspecialchars($form['prix']) ?>" class="<?= isset($errors['prix']) ? 'erreur' : '' ?>" step="0.001" min="0" placeholder="Ex: 3.500" required>
                    <?php if (isset($errors['prix'])): ?><div class="msg-erreur">⚠ <?= $errors['prix'] ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="categorie_id">Catégorie *</label>
                    <select id="categorie_id" name="categorie_id" class="<?= isset($errors['categorie_id']) ? 'erreur' : '' ?>" required>
                        <option value="">— Sélectionner une catégorie —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $form['categorie_id'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['categorie_id'])): ?><div class="msg-erreur">⚠ <?= $errors['categorie_id'] ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="image">Image du produit</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                    <small style="color:#999; font-size:0.82rem;">Formats acceptés : JPG, PNG, WEBP — Max 2 Mo</small>
                    <?php if (isset($errors['image'])): ?><div class="msg-erreur">⚠ <?= $errors['image'] ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="disponible" name="disponible" <?= $form['disponible'] ? 'checked' : '' ?>>
                        <label for="disponible" style="margin:0; font-weight:500;">Produit disponible</label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">➕ Ajouter le produit</button>
                <a href="index.php" class="btn-annuler">Annuler</a>
            </form>
        </div>
    </main>
</body>
</html>
