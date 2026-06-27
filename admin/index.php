<?php
// ============================================================
//  admin/index.php — Interface d'administration
//  Liste tous les produits avec boutons Modifier / Supprimer
// ============================================================

require_once '../config/config.php';

// ===== TRAITEMENT : Suppression d'un produit (via bouton formulaire) =====
$msg_succes = '';
$msg_erreur = '';

if (isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $db   = getDB();
            $stmt = $db->prepare("DELETE FROM produits WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $msg_succes = "Produit #$id supprimé avec succès.";
        } catch (PDOException $e) {
            $msg_erreur = ($e->getCode() === '23000')
                ? 'Impossible de supprimer : ce produit est lié à des commandes.'
                : 'Erreur lors de la suppression.';
        }
    }
}

// ===== RÉCUPÉRER TOUS LES PRODUITS =====
try {
    $db   = getDB();
    $stmt = $db->prepare("
        SELECT p.*, c.nom AS categorie_nom
        FROM produits p
        JOIN categories c ON p.categorie_id = c.id
        ORDER BY c.id ASC, p.id DESC
    ");
    $stmt->execute();
    $produits = $stmt->fetchAll();
} catch (PDOException $e) {
    $produits = [];
    $msg_erreur = 'Erreur de connexion à la base de données.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Black Coffee</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #F5F5F5; color: #333; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 240px; position: fixed; top: 0; left: 0; height: 100vh;
            background: linear-gradient(180deg, #3E2723 0%, #2C1810 100%);
            padding: 2rem 1.5rem; color: #FFF8F0;
        }
        .sidebar-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem; color: #A67C52;
            margin-bottom: 2rem; padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255,248,240,0.1);
        }
        .sidebar-logo span { display: block; font-size: 0.8rem; color: #BCAAA4; font-family: 'Poppins', sans-serif; font-weight: 400; }
        .sidebar-nav { list-style: none; }
        .sidebar-nav li { margin-bottom: 0.5rem; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 0.8rem;
            color: #BCAAA4; text-decoration: none;
            padding: 0.8rem 1rem; border-radius: 10px;
            font-size: 0.95rem; transition: all 0.3s ease;
        }
        .sidebar-nav a:hover, .sidebar-nav a.actif {
            background: rgba(166,124,82,0.2); color: #FFF8F0;
        }
        .sidebar-nav a.actif { background: rgba(166,124,82,0.3); }

        /* ===== CONTENU PRINCIPAL ===== */
        .main { margin-left: 240px; padding: 2rem; }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 2rem;
        }
        .page-header h1 { font-size: 1.8rem; color: #3E2723; font-family: 'Playfair Display', serif; }

        /* ===== BOUTON AJOUTER ===== */
        .btn {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.7rem 1.5rem; border-radius: 10px;
            font-family: 'Poppins', sans-serif; font-size: 0.9rem;
            font-weight: 600; cursor: pointer; border: none;
            text-decoration: none; transition: all 0.3s ease;
        }
        .btn-primaire { background: #A67C52; color: white; }
        .btn-primaire:hover { background: #8B6F47; transform: translateY(-2px); }
        .btn-modifier { background: #E3F2FD; color: #1565C0; font-size: 0.85rem; padding: 0.5rem 1rem; }
        .btn-modifier:hover { background: #1565C0; color: white; }
        .btn-supprimer { background: #FFEBEE; color: #C62828; font-size: 0.85rem; padding: 0.5rem 1rem; border: none; cursor: pointer; font-family: 'Poppins', sans-serif; font-weight: 600; border-radius: 10px; }
        .btn-supprimer:hover { background: #C62828; color: white; }

        /* ===== ALERTES ===== */
        .alerte {
            padding: 1rem 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 0.8rem; font-size: 0.95rem;
        }
        .alerte-succes { background: #E8F5E9; color: #1B5E20; }
        .alerte-erreur { background: #FFEBEE; color: #B71C1C; }

        /* ===== STATS RAPIDES ===== */
        .stats-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem; margin-bottom: 2rem;
        }
        .stat-card {
            background: white; border-radius: 15px;
            padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .stat-card .stat-val { font-size: 2.5rem; font-weight: 700; color: #A67C52; }
        .stat-card .stat-label { color: #795548; font-size: 0.9rem; margin-top: 0.3rem; }

        /* ===== TABLEAU ===== */
        .table-card {
            background: white; border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06); overflow: hidden;
        }
        .table-card table { width: 100%; border-collapse: collapse; }
        .table-card th {
            background: #F5E6D3; color: #5D4037;
            padding: 1rem 1.2rem; text-align: left;
            font-size: 0.85rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .table-card td {
            padding: 1rem 1.2rem; border-bottom: 1px solid #F5F5F5;
            font-size: 0.92rem; color: #444;
            vertical-align: middle;
        }
        .table-card tr:last-child td { border-bottom: none; }
        .table-card tr:hover td { background: #FFFBF5; }

        .badge-cat {
            background: #FFF8F0; color: #A67C52;
            padding: 0.2rem 0.7rem; border-radius: 20px;
            font-size: 0.78rem; font-weight: 600;
        }
        .badge-dispo   { background: #E8F5E9; color: #2E7D32; padding: 0.2rem 0.7rem; border-radius: 20px; font-size: 0.78rem; }
        .badge-indispo { background: #FFEBEE; color: #C62828; padding: 0.2rem 0.7rem; border-radius: 20px; font-size: 0.78rem; }

        .actions { display: flex; gap: 0.5rem; }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            ☕ Black Coffee
            <span>Administration</span>
        </div>
        <ul class="sidebar-nav">
            <li><a href="index.php" class="actif">📋 Produits</a></li>
            <li><a href="add.php">➕ Ajouter produit</a></li>
            <li><a href="../accueil.php" target="_blank">🌐 Voir le site</a></li>
        </ul>
    </aside>

    <!-- ===== CONTENU ===== -->
    <main class="main">

        <div class="page-header">
            <h1>Gestion des produits</h1>
            <a href="add.php" class="btn btn-primaire">➕ Ajouter un produit</a>
        </div>

        <!-- Messages -->
        <?php if ($msg_succes): ?>
            <div class="alerte alerte-succes">✓ <?= htmlspecialchars($msg_succes) ?></div>
        <?php endif; ?>
        <?php if ($msg_erreur): ?>
            <div class="alerte alerte-erreur">✗ <?= htmlspecialchars($msg_erreur) ?></div>
        <?php endif; ?>

        <!-- Stats rapides -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-val"><?= count($produits) ?></div>
                <div class="stat-label">Produits au total</div>
            </div>
            <div class="stat-card">
                <div class="stat-val"><?= count(array_filter($produits, fn($p) => $p['disponible'])) ?></div>
                <div class="stat-label">Produits disponibles</div>
            </div>
            <div class="stat-card">
                <div class="stat-val"><?= count(array_unique(array_column($produits, 'categorie_nom'))) ?></div>
                <div class="stat-label">Catégories</div>
            </div>
        </div>

        <!-- Tableau des produits -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produits)): ?>
                        <?php foreach ($produits as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($p['nom']) ?></strong>
                                    <?php if (!empty($p['description'])): ?>
                                        <br><small style="color:#999;"><?= htmlspecialchars(substr($p['description'], 0, 50)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge-cat"><?= htmlspecialchars($p['categorie_nom']) ?></span></td>
                                <td><strong><?= number_format($p['prix'], 3) ?> DT</strong></td>
                                <td>
                                    <span class="<?= $p['disponible'] ? 'badge-dispo' : 'badge-indispo' ?>">
                                        <?= $p['disponible'] ? '✓ Disponible' : '✗ Épuisé' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <!-- Bouton Modifier -->
                                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-modifier">✏️ Modifier</a>

                                        <!-- Bouton Supprimer avec confirmation -->
                                        <form method="POST" action="index.php"
                                              onsubmit="return confirm('Supprimer « <?= htmlspecialchars($p['nom']) ?> » ?\nCette action est irréversible.')">
                                            <input type="hidden" name="action" value="supprimer">
                                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                            <button type="submit" class="btn-supprimer">🗑 Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 3rem; color:#999;">
                                Aucun produit trouvé. <a href="add.php" style="color:#A67C52;">Ajouter le premier →</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>
