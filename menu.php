<?php
// ============================================================
//  menu.php — Menu dynamique depuis la base de données
// ============================================================

$page_active = 'menu';
$page_title  = 'Notre Menu';

require_once 'includes/header.php';
require_once 'config/config.php';

// --- Récupérer toutes les catégories ---
try {
    $db = getDB();

    $stmt_cats = $db->prepare("SELECT * FROM categories ORDER BY id ASC");
    $stmt_cats->execute();
    $categories = $stmt_cats->fetchAll();

    // --- Récupérer tous les produits disponibles groupés par catégorie ---
    // On utilise la vue qu'on a créée dans le SQL
    $stmt_prods = $db->prepare("SELECT * FROM vue_menu");
    $stmt_prods->execute();
    $tous_produits = $stmt_prods->fetchAll();

    // Regrouper les produits par slug de catégorie en PHP
    // Résultat : ['cafes-chauds' => [...produits...], 'cafes-froids' => [...], ...]
    $produits_par_categorie = [];
    foreach ($tous_produits as $produit) {
        $produits_par_categorie[$produit['categorie_slug']][] = $produit;
    }

} catch (PDOException $e) {
    $categories = [];
    $produits_par_categorie = [];
}
?>

<style>
    /* ===== MENU HEADER ===== */
    .menu-header {
        text-align: center;
        padding: 4rem 2rem 2rem;
    }
    .menu-header h1 { font-size: 3.5rem; color: #6D4C41; margin-bottom: 1rem; }
    .menu-header p  { color: #795548; font-size: 1.1rem; }

    /* ===== FILTRES PAR CATÉGORIE ===== */
    .filtres {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
        margin: 2rem 0;
        padding: 0 2rem;
    }
    .filtre-btn {
        padding: 0.7rem 1.8rem;
        border: 2px solid #A67C52;
        border-radius: 30px;
        background: transparent;
        color: #A67C52;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filtre-btn:hover,
    .filtre-btn.actif {
        background: #A67C52;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(166,124,82,0.35);
    }

    /* ===== SECTIONS CATÉGORIES ===== */
    .categorie-section { margin-bottom: 4rem; }
    .categorie-titre {
        font-size: 2rem;
        color: #6D4C41;
        margin-bottom: 1.5rem;
        padding-bottom: 0.8rem;
        border-bottom: 3px solid #F5E6D3;
        position: relative;
    }
    .categorie-titre::after {
        content: '';
        position: absolute;
        bottom: -3px; left: 0;
        width: 80px; height: 3px;
        background: linear-gradient(90deg, #A67C52, transparent);
    }

    /* ===== GRILLE PRODUITS ===== */
    .produits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }
    .produit-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        transition: all 0.35s ease;
        cursor: default;
    }
    .produit-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.13);
    }
    .produit-img {
        width: 100%; height: 180px;
        object-fit: cover;
    }
    .produit-placeholder {
        width: 100%; height: 180px;
        background: linear-gradient(135deg, #FFF8F0 0%, #F5E6D3 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 3.5rem;
    }
    .produit-body { padding: 1.2rem; }
    .produit-nom  { font-size: 1.15rem; color: #3E2723; margin-bottom: 0.4rem; font-family: 'Playfair Display', serif; }
    .produit-desc { font-size: 0.88rem; color: #795548; margin-bottom: 0.8rem; line-height: 1.5; min-height: 40px; }
    .produit-footer { display: flex; justify-content: space-between; align-items: center; }
    .produit-prix {
        font-size: 1.2rem; font-weight: 700; color: #A67C52;
    }
    .badge-dispo {
        font-size: 0.75rem; padding: 0.25rem 0.7rem;
        border-radius: 20px; font-weight: 600;
    }
    .dispo     { background: #E8F5E9; color: #2E7D32; }
    .indispo   { background: #FFEBEE; color: #C62828; }

    /* ===== MESSAGE VIDE ===== */
    .menu-vide {
        text-align: center; padding: 4rem 2rem; color: #795548;
    }
    .menu-vide p { font-size: 1.1rem; margin-top: 1rem; }

    @media (max-width: 768px) {
        .menu-header h1 { font-size: 2.2rem; }
        .produits-grid  { grid-template-columns: 1fr; }
    }
</style>

<!-- ===== EN-TÊTE DU MENU ===== -->
<div class="menu-header">
    <h1>Notre Menu</h1>
    <p>Découvrez toutes nos préparations faites avec passion</p>
</div>

<!-- ===== FILTRES (boutons de catégorie) ===== -->
<?php if (!empty($categories)): ?>
    <div class="filtres">
        <button class="filtre-btn actif" data-filtre="tout">Tout voir</button>
        <?php foreach ($categories as $cat): ?>
            <button class="filtre-btn" data-filtre="<?= htmlspecialchars($cat['slug']) ?>">
                <?= htmlspecialchars($cat['nom']) ?>
            </button>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- ===== PRODUITS PAR CATÉGORIE (dynamique) ===== -->
<div class="container">

    <?php if (!empty($produits_par_categorie)): ?>

        <?php foreach ($categories as $cat): ?>
            <?php
            $slug = $cat['slug'];
            // Si cette catégorie n'a pas de produits, on passe
            if (empty($produits_par_categorie[$slug])) continue;
            ?>

            <section class="categorie-section" data-categorie="<?= htmlspecialchars($slug) ?>">
                <h2 class="categorie-titre">
                    <?= htmlspecialchars($cat['nom']) ?>
                    <small style="font-size:0.9rem; color:#A67C52; font-weight:400; margin-left:1rem;">
                        (<?= count($produits_par_categorie[$slug]) ?> articles)
                    </small>
                </h2>

                <div class="produits-grid">
                    <?php foreach ($produits_par_categorie[$slug] as $produit): ?>
                        <div class="produit-card">

                            <?php if (!empty($produit['image']) && file_exists($produit['image'])): ?>
                                <img class="produit-img"
                                     src="<?= htmlspecialchars($produit['image']) ?>"
                                     alt="<?= htmlspecialchars($produit['nom']) ?>">
                            <?php else: ?>
                                <div class="produit-placeholder">☕</div>
                            <?php endif; ?>

                            <div class="produit-body">
                                <h3 class="produit-nom">
                                    <?= htmlspecialchars($produit['nom']) ?>
                                </h3>
                                <p class="produit-desc">
                                    <?= htmlspecialchars($produit['description'] ?? '') ?>
                                </p>
                                <div class="produit-footer">
                                    <span class="produit-prix">
                                        <?= number_format($produit['prix'], 3) ?> DT
                                    </span>
                                    <span class="badge-dispo <?= $produit['disponible'] ? 'dispo' : 'indispo' ?>">
                                        <?= $produit['disponible'] ? '✓ Disponible' : '✗ Épuisé' ?>
                                    </span>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

        <?php endforeach; ?>

    <?php else: ?>
        <div class="menu-vide">
            <div style="font-size: 4rem;">☕</div>
            <p>Le menu est en cours de préparation…</p>
            <p style="font-size:0.9rem; margin-top:0.5rem;">
                Vérifiez que la base de données est bien configurée.
            </p>
        </div>
    <?php endif; ?>

</div>

<!-- ===== JAVASCRIPT : Filtres par catégorie ===== -->
<script>
document.querySelectorAll('.filtre-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // 1. Mettre le bouton cliqué comme actif
        document.querySelectorAll('.filtre-btn').forEach(b => b.classList.remove('actif'));
        this.classList.add('actif');

        const filtre = this.dataset.filtre;

        // 2. Afficher/masquer les sections selon le filtre
        document.querySelectorAll('.categorie-section').forEach(section => {
            if (filtre === 'tout' || section.dataset.categorie === filtre) {
                section.style.display = 'block';
                // Animation d'apparition
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    section.style.transition = 'all 0.4s ease';
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, 50);
            } else {
                section.style.display = 'none';
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
