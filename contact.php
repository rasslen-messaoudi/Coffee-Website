<?php
// ============================================================
//  contact.php — Page de contact avec traitement PHP
// ============================================================

$page_active = 'contact';
$page_title  = 'Contact';

require_once 'includes/header.php';

// --- Variables pour les messages et la repopulation du formulaire ---
$success = false;    // true si le message a été envoyé avec succès
$errors  = [];       // tableau des erreurs de validation
$form    = [         // valeurs du formulaire (pour re-remplir après erreur)
    'name'    => '',
    'email'   => '',
    'message' => '',
];

// ============================================================
//  Traitement du formulaire (quand l'utilisateur clique "Envoyer")
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. RÉCUPÉRER et NETTOYER les données
    //    trim() supprime les espaces au début/fin
    //    htmlspecialchars() empêche les injections HTML/XSS
    $form['name']    = trim($_POST['name']    ?? '');
    $form['email']   = trim($_POST['email']   ?? '');
    $form['message'] = trim($_POST['message'] ?? '');

    // 2. VALIDER les données
    if (empty($form['name'])) {
        $errors['name'] = 'Le nom est obligatoire.';
    } elseif (strlen($form['name']) < 2) {
        $errors['name'] = 'Le nom doit contenir au moins 2 caractères.';
    } elseif (strlen($form['name']) > 100) {
        $errors['name'] = 'Le nom est trop long (max 100 caractères).';
    }

    if (empty($form['email'])) {
        $errors['email'] = 'L\'email est obligatoire.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        // filter_var avec FILTER_VALIDATE_EMAIL = validation d'email intégrée à PHP
        $errors['email'] = 'L\'adresse email n\'est pas valide.';
    }

    if (empty($form['message'])) {
        $errors['message'] = 'Le message est obligatoire.';
    } elseif (strlen($form['message']) < 10) {
        $errors['message'] = 'Le message doit contenir au moins 10 caractères.';
    } elseif (strlen($form['message']) > 2000) {
        $errors['message'] = 'Le message est trop long (max 2000 caractères).';
    }

    // 3. Si aucune erreur → traiter l'envoi
    if (empty($errors)) {

        // Option A : Envoyer par email avec mail() de PHP
        // (nécessite un serveur SMTP configuré)
        $to      = 'contact@blackcoffee.tn';
        $subject = 'Nouveau message de ' . $form['name'];
        $body    = "Nom: {$form['name']}\nEmail: {$form['email']}\n\nMessage:\n{$form['message']}";
        $headers = "From: noreply@blackcoffee.tn\r\nReply-To: {$form['email']}";

        // Sur XAMPP local, mail() ne fonctionne pas sans SMTP
        // On simule le succès pour le développement
        // En production : remplace par mail($to, $subject, $body, $headers)
        $email_envoye = true; // Simulé — en production : $email_envoye = mail(...);

        // Option B (plus fiable) : Sauvegarder dans la BDD
        // Décommente ce bloc quand tu veux sauvegarder les messages
        /*
        require_once 'config/config.php';
        try {
            $db   = getDB();
            $stmt = $db->prepare("
                INSERT INTO messages_contact (nom, email, message)
                VALUES (:nom, :email, :message)
            ");
            $stmt->execute([
                ':nom'     => $form['name'],
                ':email'   => $form['email'],
                ':message' => $form['message'],
            ]);
            $email_envoye = true;
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur technique. Veuillez réessayer.';
        }
        */

        if ($email_envoye) {
            $success = true;
            // Vider le formulaire après succès
            $form = ['name' => '', 'email' => '', 'message' => ''];
        }
    }
}
?>

<style>
    /* ===== PAGE CONTACT ===== */
    .contact-header {
        text-align: center;
        padding: 4rem 2rem 2rem;
    }
    .contact-header h1 { font-size: 3.5rem; color: #6D4C41; margin-bottom: 1rem; }
    .contact-header p  { color: #795548; font-size: 1.1rem; }

    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-top: 2rem;
        margin-bottom: 4rem;
    }

    /* ===== FORMULAIRE ===== */
    .contact-form-section h2,
    .contact-map-section h2 {
        font-size: 2rem;
        color: #6D4C41;
        margin-bottom: 1.5rem;
        padding-bottom: 0.8rem;
        border-bottom: 3px solid #F5E6D3;
        position: relative;
    }
    .contact-form-section h2::after,
    .contact-map-section h2::after {
        content: '';
        position: absolute;
        bottom: -3px; left: 0;
        width: 60px; height: 3px;
        background: linear-gradient(90deg, #A67C52, transparent);
    }

    .contact-form { display: flex; flex-direction: column; gap: 1.2rem; }

    .form-group { display: flex; flex-direction: column; }
    .form-group label {
        color: #6D4C41;
        margin-bottom: 0.4rem;
        font-weight: 600;
        font-size: 0.95rem;
    }
    .form-group input,
    .form-group textarea {
        padding: 1rem 1.2rem;
        border: 2px solid #EFEBE9;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        color: #3E2723;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #A67C52;
        box-shadow: 0 0 0 4px rgba(166,124,82,0.1);
    }

    /* Champ avec erreur */
    .form-group input.erreur,
    .form-group textarea.erreur {
        border-color: #E53935;
        background: #FFF8F8;
    }
    .message-erreur {
        color: #C62828;
        font-size: 0.85rem;
        margin-top: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .form-group textarea { min-height: 140px; resize: vertical; }

    .submit-btn {
        background: linear-gradient(135deg, #A67C52 0%, #8B6F47 100%);
        color: white;
        padding: 1.1rem 2.5rem;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        box-shadow: 0 4px 15px rgba(166,124,82,0.35);
    }
    .submit-btn:hover {
        background: linear-gradient(135deg, #8B6F47 0%, #6D4C41 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(166,124,82,0.45);
    }

    /* ===== MESSAGES D'ALERTE ===== */
    .alerte {
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }
    .alerte-succes {
        background: #E8F5E9;
        color: #1B5E20;
        border: 1px solid #A5D6A7;
    }
    .alerte-erreur {
        background: #FFEBEE;
        color: #B71C1C;
        border: 1px solid #FFCDD2;
    }

    /* ===== CARTE ET INFOS ===== */
    .map-container {
        width: 100%; height: 350px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    .map-container iframe { width: 100%; height: 100%; border: none; }

    .contact-info { margin-top: 1.5rem; }
    .contact-info h3 { color: #6D4C41; margin-bottom: 1rem; font-size: 1.4rem; }
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
        margin-bottom: 0.8rem;
        color: #5D4037;
        font-size: 1rem;
    }
    .info-icon { font-size: 1.2rem; flex-shrink: 0; margin-top: 0.1rem; }

    @media (max-width: 768px) {
        .contact-header h1    { font-size: 2.2rem; }
        .contact-container    { grid-template-columns: 1fr; }
    }
</style>

<div class="contact-header">
    <h1>Contactez-nous</h1>
    <p>Nous sommes à votre écoute — réponse sous 24h</p>
</div>

<div class="container">
    <div class="contact-container">

        <!-- ===== COLONNE GAUCHE : Formulaire ===== -->
        <div class="contact-form-section">
            <h2>Envoyez-nous un message</h2>

            <?php if ($success): ?>
                <!-- Message de succès affiché après envoi réussi -->
                <div class="alerte alerte-succes">
                    ✓ Votre message a été envoyé avec succès ! Nous vous répondrons bientôt.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors['general'])): ?>
                <div class="alerte alerte-erreur">
                    ✗ <?= htmlspecialchars($errors['general']) ?>
                </div>
            <?php endif; ?>

            <!-- Le formulaire POST envoie sur la même page (contact.php) -->
            <form class="contact-form" method="POST" action="contact.php">

                <!-- Champ Nom -->
                <div class="form-group">
                    <label for="name">Nom complet *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($form['name']) ?>"
                        class="<?= isset($errors['name']) ? 'erreur' : '' ?>"
                        placeholder="Votre nom complet"
                        required
                    >
                    <?php if (isset($errors['name'])): ?>
                        <span class="message-erreur">⚠ <?= htmlspecialchars($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Champ Email -->
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($form['email']) ?>"
                        class="<?= isset($errors['email']) ? 'erreur' : '' ?>"
                        placeholder="votre@email.com"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <span class="message-erreur">⚠ <?= htmlspecialchars($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Champ Message -->
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea
                        id="message"
                        name="message"
                        class="<?= isset($errors['message']) ? 'erreur' : '' ?>"
                        placeholder="Écrivez votre message ici..."
                        required
                    ><?= htmlspecialchars($form['message']) ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <span class="message-erreur">⚠ <?= htmlspecialchars($errors['message']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="submit-btn">
                    📧 Envoyer le message
                </button>

            </form>
        </div>

        <!-- ===== COLONNE DROITE : Carte + Infos ===== -->
        <div class="contact-map-section">
            <h2>Où nous trouver</h2>

            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3235.3821828889996!2d10.635083315207834!3d35.82577698016849!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12fd8b1e8c1c4e6d%3A0x7f7b0c0c0c0c0c0c!2sSousse%2C%20Tunisia!5e0!3m2!1sen!2sus!4v1234567890123"
                    allowfullscreen=""
                    loading="lazy"
                    title="Localisation Black Coffee Sousse">
                </iframe>
            </div>

            <div class="contact-info">
                <h3>Nos informations</h3>
                <div class="info-item">
                    <span class="info-icon">📍</span>
                    <span>123 Avenue Habib Bourguiba, Sousse, Tunisie</span>
                </div>
                <div class="info-item">
                    <span class="info-icon">📞</span>
                    <span><a href="tel:+21673123456" style="color:#5D4037; text-decoration:none;">+216 73 123 456</a></span>
                </div>
                <div class="info-item">
                    <span class="info-icon">✉️</span>
                    <span><a href="mailto:contact@blackcoffee.tn" style="color:#5D4037; text-decoration:none;">contact@blackcoffee.tn</a></span>
                </div>
                <div class="info-item">
                    <span class="info-icon">⏰</span>
                    <div>
                        <div>Lundi – Vendredi : 7h00 – 22h00</div>
                        <div>Samedi : 8h00 – 23h00</div>
                        <div>Dimanche : 8h00 – 22h00</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
