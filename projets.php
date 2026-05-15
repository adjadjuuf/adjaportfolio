<?php 
require 'fonctions.php'; 

$projets = [
    [
        'id'           => 'm1',
        'titre'        => '🗑️ Poubelle connectée',
        'description'  => 'Développement d’un système IoT pour l\'automatisation de la gestion des déchets.',
        'detail'       => 'Ce projet consiste à concevoir une poubelle intelligente capable de s’ouvrir automatiquement.',
        'tech'         => 'Arduino / ESP32, Ultrasons',
        'image_principale' => 'images/poubelle ferme.jpeg',
        'image_preuve'     => 'images/poubelle ouverte.jpeg'
    ],
    [
        'id'           => 'm2',
        'titre'        => '🌡️ Capteur intelligent',
        'description'  => 'Collecte de données environnementales en temps réel avec microcontrôleurs.',
        'detail'       => 'Interaction entre matériel et logiciel pour le traitement de données.',
        'tech'         => 'Arduino, Capteurs DHT',
        'image_principale' => 'images/esp32.jpeg',
        'image_preuve'     => 'images/code esp32.jpeg'
    ],
    [
        'id'           => 'm4',
        'titre'        => '🗄️ Gestion de BDD',
        'description'  => 'Modélisation Merise et implémentation de requêtes SQL complexes.',
        'detail'       => 'Organisation efficace des informations clients et commandes.',
        'tech'         => 'SQL, Merise',
        'image_principale' => 'images/base de données.jpeg',
        'image_preuve'     => 'images/schema base de donnée.jpeg'
    ],
    [
        'id'           => 'm5',
        'titre'        => '🌐 Simulation Réseau',
        'description'  => 'Configuration IP et tests de connectivité sur Cisco Packet Tracer.',
        'detail'       => 'Compréhension des bases de la communication réseau.',
        'tech'         => 'Cisco Packet Tracer',
        'image_principale' => 'images/shema reseau.jpeg',
        'image_preuve'     => 'images/preuve reseau.jpeg'
    ]
];

$mot_cle = nettoyer($_GET['q'] ?? '');
$resultats = [];

if ($mot_cle !== '') {
    foreach ($projets as $projet) {
        if (stripos($projet['titre'], $mot_cle) !== false || stripos($projet['description'], $mot_cle) !== false) {
            $resultats[] = $projet;
        }
    }
} else {
    $resultats = $projets;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Détaillé | Adja Ndew Diouf</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root { --bg-vanilla: #D8C5B4; --mauve-old: #683844; --rose-copper: #B77D84; --temptress: #422133; --white: #ffffff; --text-dark: #331a22; }
        .section-intro { padding: 80px 0 40px; text-align: center; }
        .section-intro h2 { font-family: 'Playfair Display'; font-size: clamp(2rem, 8vw, 4rem); color: var(--mauve-old); margin-bottom: 25px; }
        .section-intro p { max-width: 800px; margin: 0 auto; font-size: 1.1rem; opacity: 0.9; line-height: 1.8; }
        .section-title { font-family: 'Playfair Display'; font-size: clamp(1.8rem, 5vw, 2.8rem); text-align: center; margin-bottom: 50px; color: var(--temptress); position: relative; }
        .section-title::after { content: ''; display: block; width: 50px; height: 3px; background: var(--rose-copper); margin: 15px auto; }
        .realisations-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 100px; }
        .project-card { background: var(--white); border-radius: 4px; overflow: hidden; transition: 0.5s; display: flex; flex-direction: column; }
        .project-card:hover { transform: translateY(-12px); box-shadow: 0 40px 80px rgba(66, 33, 51, 0.15); }
        .project-img { width: 100%; height: 250px; object-fit: cover; }
        .project-content { padding: 30px; flex-grow: 1; display: flex; flex-direction: column; }
        .project-content h3 { font-family: 'Playfair Display'; font-size: 1.6rem; margin-bottom: 15px; color: var(--mauve-old); }
        .btn-trigger { margin-top: auto; align-self: flex-start; padding: 12px 25px; border: 2px solid var(--rose-copper); color: var(--rose-copper); font-weight: 800; cursor: pointer; text-transform: uppercase; letter-spacing: 2px; transition: 0.3s; text-align: center; }
        .btn-trigger:hover { background: var(--rose-copper); color: var(--white); }
        .modal-checkbox { display: none; }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(51, 26, 34, 0.98); display: none; justify-content: center; align-items: center; z-index: 9999; padding: 20px; }
        .modal-checkbox:checked+.modal-overlay { display: flex; }
        .modal-content { background: var(--bg-vanilla); max-width: 1100px; width: 100%; max-height: 90vh; overflow-y: auto; position: relative; padding: 40px; border-radius: 4px; }
        .close-btn { position: absolute; top: 10px; right: 20px; font-size: 2.5rem; cursor: pointer; color: var(--temptress); }
        .modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .proof-img { width: 100%; border-radius: 4px; }
        .wip-section { background: var(--temptress); padding: 80px 0; color: var(--white); }
        .wip-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 40px; }
        .wip-card { padding: 30px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .wip-card h4 { font-family: 'Playfair Display'; font-size: 1.4rem; color: var(--rose-copper); }
        .search-container { text-align: center; margin-bottom: 40px; }
        .search-container input { padding: 10px 20px; border: 1px solid var(--rose-copper); border-radius: 20px; width: 300px; }
    </style>
</head>

<body class="vanilla-theme">
    <?php include 'composants/navigation.php'; ?>

    <main>
        <section class="section-intro container">
            <h2>Réalisations & Perspectives</h2>
            <div class="search-container">
                <form action="projets.php" method="GET">
                    <input type="text" name="q" placeholder="Rechercher un projet..." value="<?= htmlspecialchars($mot_cle) ?>">
                    <button type="submit" class="btn-trigger" style="padding: 8px 15px;">🔍</button>
                </form>
            </div>
        </section>

        <section class="container">
            <h3 class="section-title">Mes Réalisations Terminées</h3>
            <div class="realisations-grid">
                <?php foreach ($resultats as $p) : ?>
                    <article class="project-card">
                        <img src="<?= htmlspecialchars($p['image_principale']) ?>" class="project-img" alt="Projet">
                        <div class="project-content">
                            <h3><?= htmlspecialchars($p['titre']) ?></h3>
                            <p><?= htmlspecialchars($p['description']) ?></p>
                            <label for="<?= $p['id'] ?>" class="btn-trigger">Voir plus clair</label>
                        </div>
                    </article>

                    <input type="checkbox" id="<?= $p['id'] ?>" class="modal-checkbox">
                    <div class="modal-overlay">
                        <div class="modal-content">
                            <label for="<?= $p['id'] ?>" class="close-btn">&times;</label>
                            <div class="modal-grid">
                                <div class="modal-info">
                                    <h2><?= htmlspecialchars($p['titre']) ?></h2>
                                    <p><?= htmlspecialchars($p['detail']) ?></p>
                                    <div class="proof-list">
                                        <h4>🧰 Tech : <?= htmlspecialchars($p['tech']) ?></h4>
                                    </div>
                                </div>
                                <img src="<?= htmlspecialchars($p['image_preuve']) ?>" class="proof-img" alt="Preuve">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="wip-section">
            <div class="container">
                <h3 class="section-title" style="color: var(--white); margin-top: 0;">En plein développement</h3>
                <div class="wip-grid">
                    <div class="wip-card">
                        <h4>E-commerce PHP</h4>
                        <p>Plateforme complète avec gestion de panier et admin.</p>
                    </div>
                    <div class="wip-card">
                        <h4>Python Auto</h4>
                        <p>Scripts d'optimisation des flux systèmes.</p>
                    </div>
                    <div class="wip-card">
                        <h4>VMware Admin</h4>
                        <p>Infrastructures Windows Server virtualisées.</p>
                    </div>
                    <div class="wip-card">
                        <h4>Dashboard IoT</h4>
                        <p>Visualisation graphique des données capteurs.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'composants/pied-de-page.php'; ?>
</body>
</html>