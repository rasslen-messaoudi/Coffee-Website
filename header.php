<?php
// ============================================================
//  includes/header.php — Header réutilisable
//  Chaque page l'inclut avec : require_once '../includes/header.php';
//  La variable $page_active doit être définie AVANT l'include
//  Ex: $page_active = 'accueil'; puis require_once ...
// ============================================================
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Coffee<?php if (!empty($page_title)) echo ' - ' . htmlspecialchars($page_title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFF8F0 0%, #F5E6D3 100%);
            color: #3E2723;
            line-height: 1.6;
            min-height: 100vh;
        }
        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; font-weight: 700; }

        /* ===== HEADER & NAVIGATION ===== */
        header {
            background: linear-gradient(135deg, #8B6F47 0%, #A67C52 100%);
            padding: 1.2rem 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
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
            width: 50px; height: 50px;
            background: linear-gradient(135deg, #FFF8F0 0%, #F5E6D3 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: rotate 10s linear infinite;
        }
        @keyframes rotate {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(10deg); }
        }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a {
            color: #FFF8F0;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.4s ease;
            padding: 0.7rem 1.5rem;
            border-radius: 30px;
        }
        .nav-links a:hover { transform: translateY(-3px); }
        .nav-links a.active {
            background: rgba(255, 248, 240, 0.25);
            box-shadow: 0 4px 15px rgba(255, 248, 240, 0.2);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }

        /* ===== FOOTER ===== */
        footer {
            background: linear-gradient(135deg, #3E2723 0%, #2C1810 100%);
            color: #FFF8F0;
            padding: 3rem 2rem 1rem;
            margin-top: 4rem;
        }
        .footer-content {
            max-width: 1200px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 3rem; margin-bottom: 2rem;
        }
        .footer-section h3 { color: #A67C52; margin-bottom: 1rem; font-size: 1.5rem; }
        .footer-section ul { list-style: none; line-height: 2; }
        .social-links { display: flex; gap: 1rem; margin-top: 1rem; }
        .social-links a {
            width: 45px; height: 45px;
            background: linear-gradient(135deg, #A67C52 0%, #8B6F47 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; color: white;
            transition: all 0.4s ease;
        }
        .social-links a:hover { transform: translateY(-5px) scale(1.1); }
        .footer-bottom {
            text-align: center; padding-top: 2rem;
            border-top: 1px solid rgba(255,248,240,0.1);
        }
        @media (max-width: 768px) {
            .nav-links { flex-direction: column; gap: 1rem; }
            .footer-content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="/black_coffee/accueil.php" class="logo">
                <div class="logo-icon">☕</div>
                <span>Black Coffee</span>
            </a>
            <ul class="nav-links">
                <?php
                // $page_active est définie dans chaque page avant l'include
                // Elle permet d'ajouter la classe "active" sur le bon lien
                $links = [
                    'accueil' => ['url' => '/black_coffee/accueil.php',  'label' => 'Accueil'],
                    'menu'    => ['url' => '/black_coffee/menu.php',     'label' => 'Menu'],
                    'contact' => ['url' => '/black_coffee/contact.php',  'label' => 'Contact'],
                ];
                foreach ($links as $key => $link):
                    $isActive = ($page_active ?? '') === $key ? 'active' : '';
                ?>
                    <li>
                        <a href="<?= $link['url'] ?>" class="<?= $isActive ?>">
                            <?= $link['label'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>
