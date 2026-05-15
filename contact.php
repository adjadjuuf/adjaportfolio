<?php 
require 'fonctions.php'; 

$nom = $email = $prestation = $message = "";
$erreurs = [];
$succes = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = nettoyer($_POST['nom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    $prestation = nettoyer($_POST['prestation'] ?? '');
    $message = nettoyer($_POST['message'] ?? '');

    if (empty($nom)) {
        $erreurs['nom'] = "Le nom est requis.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Un email valide est requis.";
    }
    if (empty($message)) {
        $erreurs['message'] = "Veuillez décrire votre projet.";
    }

    if (empty($erreurs)) {
        $succes = true;
        
        $nom = $email = $prestation = $message = "";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Collaboration | Adja Ndew Diouf</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --bg-vanilla: #D8C5B4; --mauve-old: #683844; --rose-copper: #B77D84;
            --temptress: #422133; --white: #ffffff; --text-dark: #331a22; --input-bg: #fdfcf9;
        }

        body { background-color: var(--bg-vanilla); color: var(--text-dark); font-family: 'Inter', sans-serif; line-height: 1.7; }
        .container { width: 90%; max-width: 1000px; margin: 0 auto; }
        .contact-intro { padding: 60px 0 40px; text-align: center; }
        .contact-intro h2 { font-family: 'Playfair Display'; font-size: clamp(2rem, 8vw, 3.5rem); color: var(--mauve-old); margin-bottom: 20px; }
        .search-container { background: var(--white); padding: 30px; border-radius: 8px; margin-bottom: 40px; }
        .search-bar { display: flex; gap: 10px; flex-wrap: wrap; }
        .search-bar input { flex: 1; padding: 15px; border: 1px solid var(--bg-vanilla); border-radius: 4px; }
        .btn-link { background: var(--mauve-old); color: white; padding: 15px 25px; text-decoration: none; font-weight: 800; border-radius: 4px; font-size: 0.75rem; text-transform: uppercase; }
        
        .form-section { background: var(--white); padding: clamp(20px, 5vw, 60px); border-radius: 8px; margin-bottom: 80px; border-top: 5px solid var(--rose-copper); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }
        .field-group { display: flex; flex-direction: column; gap: 8px; }
        .field-group label { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: var(--rose-copper); }
        .field-group input, .field-group select, .field-group textarea { padding: 14px; border: 1.5px solid #eee; background: var(--input-bg); border-radius: 4px; width: 100%; }
        .btn-submit { background: var(--temptress); color: white; border: none; padding: 18px; width: 100%; margin-top: 20px; font-weight: 800; text-transform: uppercase; cursor: pointer; border-radius: 4px; }
        
        .erreur-msg { color: #b22222; font-size: 0.75rem; font-weight: bold; }
        .succes-box { background: #e6fffa; border: 1px solid #38b2ac; color: #234e52; padding: 20px; border-radius: 4px; margin-bottom: 30px; text-align: center; }
    </style>
</head>
<body class="vanilla-theme">

    <?php include 'composants/navigation.php'; ?>

    <main class="container">
        <section class="contact-intro">
            <h2>L'Art de Collaborer</h2>
            <p>Mon expertise est à votre service pour transformer vos idées complexes.</p>
        </section>

        <?php if ($succes): ?>
            <div class="succes-box">
                <strong>Merci Adja !</strong> Votre proposition de projet a été envoyée avec succès.
            </div>
        <?php endif; ?>

        <section class="form-section">
            <h3>Proposer un Projet</h3>
            <form action="contact.php" method="POST">
                <div class="form-grid">
                    <div class="field-group">
                        <label>Votre Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" placeholder="Votre nom complet">
                        <?php if (isset($erreurs['nom'])): ?>
                            <span class="erreur-msg"><?= $erreurs['nom'] ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="field-group">
                        <label>Votre Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="client@exemple.com">
                        <?php if (isset($erreurs['email'])): ?>
                            <span class="erreur-msg"><?= $erreurs['email'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="field-group full-width">
                        <label>Type de Prestation</label>
                        <select name="prestation">
                            <option value="web" <?= $prestation == 'web' ? 'selected' : '' ?>>Développement Web (CSS/HTML)</option>
                            <option value="iot" <?= $prestation == 'iot' ? 'selected' : '' ?>>Systèmes Embarqués (Arduino/IoT)</option>
                            <option value="bdd" <?= $prestation == 'bdd' ? 'selected' : '' ?>>Base de Données (Merise/SQL)</option>
                            <option value="vmware" <?= $prestation == 'vmware' ? 'selected' : '' ?>>Administration Système (VMware)</option>
                        </select>
                    </div>

                    <div class="field-group full-width">
                        <label>Description du projet</label>
                        <textarea name="message" rows="5" placeholder="Expliquez votre besoin..."><?= htmlspecialchars($message) ?></textarea>
                        <?php if (isset($erreurs['message'])): ?>
                            <span class="erreur-msg"><?= $erreurs['message'] ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Envoyer la proposition</button>
            </form>
        </section>
    </main>

    <?php include 'composants/pied-de-page.php'; ?>
</body>
</html>