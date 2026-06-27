<?php
// ============================================================
//  accueil.php — Page d'accueil
// ============================================================

// On définit quelle page est active (pour le menu de navigation)
$page_active = 'accueil';
$page_title  = 'Accueil';

// On inclut le header (qui ouvre <html>, <head>, <body> et le <nav>)
require_once 'includes/header.php';

// On charge la connexion à la base de données
require_once 'config/config.php';

// --- Récupérer 3 produits en vedette (les plus récents disponibles) ---
try {
    $db   = getDB();
    $stmt = $db->prepare("
        SELECT p.*, c.nom AS categorie_nom
        FROM produits p
        JOIN categories c ON p.categorie_id = c.id
        WHERE p.disponible = 1
        ORDER BY p.created_at DESC
        LIMIT 3
    ");
    $stmt->execute();
    $produits_vedette = $stmt->fetchAll();
} catch (PDOException $e) {
    $produits_vedette = []; // En cas d'erreur, tableau vide (la page s'affiche quand même)
}
?>

<!-- ===== STYLES SPÉCIFIQUES À L'ACCUEIL ===== -->
<style>
    /* HERO */
    .hero {
        background: linear-gradient(135deg, #3E2723 0%, #5D4037 40%, #8B6F47 100%);
        color: #FFF8F0;
        padding: 6rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: radial-gradient(ellipse at center, rgba(166,124,82,0.15) 0%, transparent 70%);
        animation: pulse 6s ease-in-out infinite;
    }
    @keyframes pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.05)} }
    .hero-content { position: relative; z-index: 1; }
    .hero h1 { font-size: 4rem; margin-bottom: 1.5rem; letter-spacing: 2px; }
    .hero p  { font-size: 1.3rem; opacity: 0.9; margin-bottom: 2.5rem; }
    .hero-btn {
        display: inline-block;
        background: linear-gradient(135deg, #A67C52 0%, #8B6F47 100%);
        color: white;
        padding: 1.2rem 3rem;
        border-radius: 50px;
        text-decoration: none;
        font-size: 1.1rem;
        font-weight: 600;
        transition: all 0.4s ease;
        box-shadow: 0 8px 30px rgba(166,124,82,0.5);
    }
    .hero-btn:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(166,124,82,0.6); }

    /* SECTION VEDETTE */
    .section-title {
        text-align: center;
        font-size: 2.5rem;
        color: #6D4C41;
        margin: 3rem 0 2rem;
    }
    .section-title span { color: #A67C52; }

    /* CARTES PRODUITS */
    .produits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    .produit-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
    }
    .produit-card:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
    .produit-card img {
        width: 100%; height: 200px;
        object-fit: cover;
    }
    .produit-card-placeholder {
        width: 100%; height: 200px;
        background: linear-gradient(135deg, #F5E6D3 0%, #EFEBE9 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem;
    }
    .produit-card-body { padding: 1.5rem; }
    .produit-card-body h3 { color: #3E2723; margin-bottom: 0.5rem; font-size: 1.3rem; }
    .produit-card-body p  { color: #795548; font-size: 0.95rem; margin-bottom: 1rem; }
    .produit-prix {
        font-size: 1.4rem;
        font-weight: 700;
        color: #A67C52;
    }
    .badge-categorie {
        display: inline-block;
        background: #FFF8F0;
        color: #A67C52;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 0.8rem;
    }

    /* SECTION POURQUOI NOUS */
    .features { background: white; padding: 4rem 2rem; margin: 3rem 0; }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
    }
    .feature-item { padding: 1.5rem; }
    .feature-icon { font-size: 3rem; margin-bottom: 1rem; }
    .feature-item h3 { color: #6D4C41; margin-bottom: 0.5rem; }
    .feature-item p  { color: #795548; font-size: 0.95rem; }

    /* BOUTON VOIR TOUT LE MENU */
    .voir-menu {
        text-align: center;
        margin: 2rem 0 4rem;
    }
    .voir-menu a {
        display: inline-block;
        border: 2px solid #A67C52;
        color: #A67C52;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }
    .voir-menu a:hover {
        background: #A67C52;
        color: white;
        transform: translateY(-3px);
    }
</style>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-content">
        <h1>☕ Black Coffee</h1>
        <p>Votre pause café dans un cadre chaleureux à Sousse</p>
        <a href="menu.php" class="hero-btn">Découvrir notre menu</a>
    </div>
</section>

<!-- ===== PRODUITS EN VEDETTE (dynamique depuis la BDD) ===== -->
<div class="container">
    <h2 class="section-title">Nos <span>spécialités</span></h2>

    <?php if (!empty($produits_vedette)): ?>
        <div class="produits-grid">
            <?php foreach ($produits_vedette as $produit): ?>
                <div class="produit-card">
                    <?php if (!empty($produit['image']) && file_exists($produit['image'])): ?>
                        <img src="<?= htmlspecialchars($produit['image']) ?>"
                             alt="<?= htmlspecialchars($produit['nom']) ?>">
                    <?php else: ?>
                        <!-- Placeholder si l'image n'existe pas -->
                        <div class="produit-card-placeholder">☕</div>
                    <?php endif; ?>

                    <div class="produit-card-body">
                        <span class="badge-categorie">
                            <?= htmlspecialchars($produit['categorie_nom']) ?>
                        </span>
                        <h3><?= htmlspecialchars($produit['nom']) ?></h3>
                        <p><?= htmlspecialchars($produit['description'] ?? '') ?></p>
                        <div class="produit-prix">
                            <?= number_format($produit['prix'], 3) ?> DT
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <!-- Message si la BDD est vide ou non connectée -->
        <p style="text-align:center; color:#795548; padding: 2rem;">
            ☕ Les spécialités arrivent bientôt...
        </p>
    <?php endif; ?>

    <div class="voir-menu">
        <a href="menu.php">Voir tout le menu →</a>
    </div>
</div>

<!-- ===== POURQUOI NOUS ===== -->
<section class="features">
    <h2 class="section-title">Pourquoi <span>nous choisir</span> ?</h2>
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon">🌱</div>
            <h3>Café de qualité</h3>
            <p>Grains sélectionnés et torréfiés avec soin</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">👨‍🍳</div>
            <h3>Baristas experts</h3>
            <p>Préparation artisanale pour chaque boisson</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🏡</div>
            <h3>Cadre chaleureux</h3>
            <p>Une atmosphère unique et accueillante</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">⏰</div>
            <h3>Ouvert tous les jours</h3>
            <p>De 8h00 à 22h00, 7 jours sur 7</p>
        </div>
    </div>
</section>

<?php
// On inclut le footer (qui ferme </body> et </html>)
require_once 'includes/footer.php';
?>
