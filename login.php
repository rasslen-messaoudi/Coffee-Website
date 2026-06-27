<?php
// ============================================================
//  login.php — Page de connexion
//  Placer à la racine : cafe_malouf_php/login.php
// ============================================================

session_start();

// Si déjà connecté → rediriger vers le menu
if (isset($_SESSION['admin_id'])) {
    header('Location: menu.php');
    exit;
}

require_once 'config/config.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare("SELECT * FROM admins WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Connexion réussie
                session_regenerate_id(true); // Sécurité : nouvel ID de session
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_logged_at'] = time();

                header('Location: menu.php');
                exit;
            } else {
                $error = 'Identifiant ou mot de passe incorrect.';
            }
        } catch (PDOException $e) {
            $error = 'Erreur de connexion à la base de données.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Black Coffee</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box
    }

    body {
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2C1810 0%, #3E2723 40%, #5D4037 100%);
        position: relative;
        overflow: hidden;
    }

    /* Cercles décoratifs en arrière-plan */
    body::before {
        content: '';
        position: absolute;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(166, 124, 82, .15) 0%, transparent 70%);
        top: -150px;
        right: -150px;
        animation: float 8s ease-in-out infinite;
    }

    body::after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(166, 124, 82, .1) 0%, transparent 70%);
        bottom: -100px;
        left: -100px;
        animation: float 10s ease-in-out infinite reverse;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0)
        }

        50% {
            transform: translateY(-20px)
        }
    }

    .login-card {
        background: rgba(255, 255, 255, .97);
        border-radius: 24px;
        padding: 3rem 2.5rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, .4);
        position: relative;
        z-index: 1;
        animation: cardIn .5s ease;
    }

    @keyframes cardIn {
        from {
            opacity: 0;
            transform: translateY(30px) scale(.97)
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1)
        }
    }

    /* Logo */
    .login-logo {
        text-align: center;
        margin-bottom: 2rem;
    }

    .logo-circle {
        width: 75px;
        height: 75px;
        background: linear-gradient(135deg, #A67C52, #8B6F47);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin: 0 auto 1rem;
        box-shadow: 0 8px 25px rgba(166, 124, 82, .4);
        animation: spin 12s linear infinite;
    }

    @keyframes spin {

        0%,
        100% {
            transform: rotate(-5deg)
        }

        50% {
            transform: rotate(5deg)
        }
    }

    .login-logo h1 {
        font-family: 'Playfair Display', serif;
        font-size: 1.9rem;
        color: #3E2723;
        margin-bottom: .25rem;
    }

    .login-logo p {
        color: #A67C52;
        font-size: .85rem;
        font-weight: 500;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    /* Séparateur */
    .divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, #F5E6D3, transparent);
        margin-bottom: 2rem;
    }

    /* Alerte erreur */
    .alert-error {
        background: #FFEBEE;
        color: #B71C1C;
        border: 1px solid #FFCDD2;
        border-radius: 12px;
        padding: .9rem 1.2rem;
        margin-bottom: 1.5rem;
        font-size: .88rem;
        display: flex;
        align-items: center;
        gap: .6rem;
        animation: shake .4s ease;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0)
        }

        25% {
            transform: translateX(-6px)
        }

        75% {
            transform: translateX(6px)
        }
    }

    /* Champs */
    .fgroup {
        margin-bottom: 1.3rem;
    }

    .fgroup label {
        display: block;
        color: #5D4037;
        font-weight: 600;
        font-size: .88rem;
        margin-bottom: .5rem;
    }

    .input-wrap {
        position: relative;
    }

    .input-wrap .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.1rem;
        pointer-events: none;
    }

    .input-wrap input {
        width: 100%;
        padding: .9rem 1rem .9rem 2.8rem;
        border: 2px solid #EFEBE9;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: .92rem;
        color: #333;
        background: white;
        transition: all .3s;
    }

    .input-wrap input:focus {
        outline: none;
        border-color: #A67C52;
        box-shadow: 0 0 0 4px rgba(166, 124, 82, .12);
    }

    .input-wrap input::placeholder {
        color: #CCC;
    }

    /* Toggle mot de passe */
    .toggle-pass {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #BCAAA4;
        font-size: 1rem;
        padding: 0;
        transition: color .2s;
    }

    .toggle-pass:hover {
        color: #A67C52;
    }

    /* Bouton connexion */
    .btn-login {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #A67C52, #8B6F47);
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s;
        box-shadow: 0 6px 20px rgba(166, 124, 82, .4);
        margin-top: .5rem;
        letter-spacing: .02em;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #8B6F47, #6D4C41);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(166, 124, 82, .5);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    /* Lien retour */
    .back-link {
        text-align: center;
        margin-top: 1.5rem;
        font-size: .85rem;
    }

    .back-link a {
        color: #A67C52;
        text-decoration: none;
        font-weight: 500;
        transition: color .2s;
    }

    .back-link a:hover {
        color: #6D4C41;
        text-decoration: underline;
    }

    /* Hint identifiants */
    .hint-box {
        background: #FFF8F0;
        border: 1px solid #F5E6D3;
        border-radius: 10px;
        padding: .8rem 1rem;
        margin-top: 1.5rem;
        font-size: .78rem;
        color: #A67C52;
        text-align: center;
    }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-logo">
            <div class="logo-circle">☕</div>
            <h1>Black Coffee</h1>
            <p>Espace Administration</p>
        </div>

        <div class="divider"></div>

        <?php if ($error): ?>
        <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="fgroup">
                <label for="username">Identifiant</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>"
                        placeholder="Votre identifiant" autocomplete="username" required>
                </div>
            </div>

            <div class="fgroup">
                <label for="password">Mot de passe</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" placeholder="Votre mot de passe"
                        autocomplete="current-password" required>
                    <button type="button" class="toggle-pass" onclick="togglePass()" id="toggle-btn"
                        title="Afficher/masquer">
                        👁
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                🔑 Se connecter
            </button>

        </form>

        <div class="back-link">
            <a href="accueil.php">← Retour au site</a>
        </div>

        <div class="hint-box">
            🔐 Identifiant : <strong>admin</strong> · Mot de passe : <strong>admin123</strong>
        </div>

    </div>

    <script>
    function togglePass() {
        const input = document.getElementById('password');
        const btn = document.getElementById('toggle-btn');
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = '🙈';
        } else {
            input.type = 'password';
            btn.textContent = '👁';
        }
    }
    </script>
</body>

</html>