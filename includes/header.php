<?php
// ============================================================
//  includes/header.php — Header avec login/logout
// ============================================================

// Démarrer la session si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$est_connecte = isset($_SESSION['admin_id']);
$admin_nom    = $_SESSION['admin_username'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Coffee<?php if (!empty($page_title)) echo ' - ' . htmlspecialchars($page_title); ?></title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;700&display=swap"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #FFF8F0 0%, #F5E6D3 100%);
        color: #3E2723;
        line-height: 1.6;
        min-height: 100vh;
    }

    h1,
    h2,
    h3,
    h4 {
        font-family: 'Playfair Display', serif;
        font-weight: 700
    }

    /* ===== HEADER ===== */
    header {
        background: linear-gradient(135deg, #8B6F47 0%, #A67C52 100%);
        padding: 1.2rem 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #FFF8F0;
        font-size: 1.8rem;
        font-weight: 700;
        font-family: 'Dancing Script', cursive;
        text-decoration: none;
    }

    .logo-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FFF8F0, #F5E6D3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .2);
        animation: rotate 10s linear infinite;
    }

    @keyframes rotate {

        0%,
        100% {
            transform: rotate(0)
        }

        50% {
            transform: rotate(10deg)
        }
    }

    /* ===== NAV LINKS ===== */
    .nav-center {
        display: flex;
        gap: 2rem;
        list-style: none;
    }

    .nav-center a {
        color: #FFF8F0;
        text-decoration: none;
        font-weight: 500;
        padding: .7rem 1.5rem;
        border-radius: 30px;
        transition: all .4s;
    }

    .nav-center a:hover {
        transform: translateY(-3px);
    }

    .nav-center a.active {
        background: rgba(255, 248, 240, .25);
        box-shadow: 0 4px 15px rgba(255, 248, 240, .2);
    }

    /* ===== AUTH ZONE ===== */
    .nav-auth {
        display: flex;
        align-items: center;
        gap: .8rem;
    }

    /* Badge admin connecté */
    .admin-badge {
        display: flex;
        align-items: center;
        gap: .5rem;
        background: rgba(255, 248, 240, .15);
        border: 1px solid rgba(255, 248, 240, .3);
        color: #FFF8F0;
        padding: .45rem 1rem;
        border-radius: 30px;
        font-size: .82rem;
        font-weight: 500;
    }

    .admin-badge .dot {
        width: 8px;
        height: 8px;
        background: #4CAF50;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 6px #4CAF50;
        animation: blink 2s infinite;
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1
        }

        50% {
            opacity: .4
        }
    }

    /* Bouton logout */
    .btn-logout {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: rgba(229, 57, 53, .8);
        color: white;
        padding: .5rem 1.1rem;
        border-radius: 30px;
        border: none;
        font-family: 'Poppins', sans-serif;
        font-size: .82rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all .3s;
    }

    .btn-logout:hover {
        background: #C62828;
        transform: translateY(-2px);
    }

    /* Bouton login */
    .btn-login-nav {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: rgba(255, 248, 240, .2);
        border: 1.5px solid rgba(255, 248, 240, .5);
        color: #FFF8F0;
        padding: .5rem 1.2rem;
        border-radius: 30px;
        font-family: 'Poppins', sans-serif;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all .3s;
    }

    .btn-login-nav:hover {
        background: rgba(255, 248, 240, .35);
        transform: translateY(-2px);
    }

    /* ===== CONTAINER ===== */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem
    }

    /* ===== FOOTER ===== */
    footer {
        background: linear-gradient(135deg, #3E2723, #2C1810);
        color: #FFF8F0;
        padding: 3rem 2rem 1rem;
        margin-top: 4rem;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 3rem;
        margin-bottom: 2rem;
    }

    .footer-section h3 {
        color: #A67C52;
        margin-bottom: 1rem;
        font-size: 1.5rem
    }

    .footer-section ul {
        list-style: none;
        line-height: 2
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem
    }

    .social-links a {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #A67C52, #8B6F47);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: white;
        transition: all .4s;
    }

    .social-links a:hover {
        transform: translateY(-5px) scale(1.1)
    }

    .footer-bottom {
        text-align: center;
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 248, 240, .1);
    }

    @media(max-width:768px) {
        .nav-center {
            flex-direction: column;
            gap: 1rem
        }

        .footer-content {
            grid-template-columns: 1fr
        }
    }
    </style>
</head>

<body>
    <header>
        <nav>
            <a href="/cafe_malouf_php/accueil.php" class="logo">
                <div class="logo-icon">☕</div>
                <span>Black Coffee</span>
            </a>

            <ul class="nav-center">
                <?php
            $links = [
                'accueil' => ['url' => '/cafe_malouf_php/accueil.php', 'label' => 'Accueil'],
                'menu'    => ['url' => '/cafe_malouf_php/menu.php',    'label' => 'Menu'],
                'contact' => ['url' => '/cafe_malouf_php/contact.php', 'label' => 'Contact'],
            ];
            foreach ($links as $key => $link):
                $isActive = ($page_active ?? '') === $key ? 'active' : '';
            ?>
                <li><a href="<?= $link['url'] ?>" class="<?= $isActive ?>"><?= $link['label'] ?></a></li>
                <?php endforeach; ?>
            </ul>

            <!-- Zone Auth -->
            <div class="nav-auth">
                <?php if ($est_connecte): ?>
                <span class="admin-badge">
                    <span class="dot"></span>
                    👤 <?= htmlspecialchars($admin_nom) ?>
                </span>
                <a href="/cafe_malouf_php/logout.php" class="btn-logout">
                    🚪 Déconnexion
                </a>
                <?php else: ?>
                <a href="/cafe_malouf_php/login.php" class="btn-login-nav">
                    🔑 Connexion
                </a>
                <?php endif; ?>
            </div>
        </nav>
    </header>