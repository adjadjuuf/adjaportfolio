<?php require 'fonctions.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adja Ndew Diouf | Software Engineer Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="vanilla-theme">

    <?php include 'composants/navigation.php'; ?>

    <main>
        <section class="hero-emilia">
            <div class="emilia-text-top">SOFTWARE</div>

            <div class="emilia-img-wrapper">
                <img src="images/mon portrait.jpeg" alt="Portrait de Adja" class="emilia-img">
            </div>

            <div class="emilia-text-bottom">ENGINEER</div>
        </section>

        <section class="presentation-bio container">
            <div class="bio-text">
                <h2>Hello, je suis Adja</h2>
                <p>bonjour, je suis ADJA NDEW Diouf, développeuse web passionnée.
                    Je conçois des solutions numériques élégantes, performantes et centrées sur l’utilisateur.
                    Mon approche allie rigueur technique et créativité pour transformer des idées en expériences
                    digitales concrètes.</p>
                <a href="a-propos.php" class="btn-main">En savoir plus sur moi</a>
            </div>
            <div class="bio-img-wrapper">
                <img src="images/mon portrait.jpeg" alt="Portrait de Adja" class="bio-img">
                <div class="img-frame"></div>
            </div>
        </section>

        <section class="expertise container">
            <div class="section-header">
                <h3>Adja Créative</h3>
                <p>L'expertise technique au service de l'innovation.</p>
            </div>

            <div class="expertise-cards">
                <div class="card expertise-card card-web">
                    <div class="card-img-holder">
                        <img src="images/devellopement web.jpeg" alt="Expertise Web">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-content">
                        <h4>💻 Web Dev</h4>
                        <p>Applications modernes, fluides et responsives (HTML5,CSS3,javascript)</p>
                    </div>
                </div>
                <div class="card expertise-card card-system">
                    <div class="card-img-holder">
                        <img src="images/programmation.jpeg" alt="Expertise programmation">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-content">
                        <h4>⚙️ programmation</h4>
                        <p>C (logique,algorithme), python (bases), java (POO)</p>
                    </div>
                </div>
                <div class="card expertise-card card-iot">
                    <div class="card-img-holder">
                        <img src="images/systeme et reseau.jpeg" alt="Expertise systeme&reseau">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-content">
                        <h4>🌐 systeme&reseau</h4>
                        <p>Administration réseau, bases linux, architecture systeme</p>
                    </div>
                </div>
            </div>
            <div class="action-center">
                <a href="a-propos.php" class="btn-main">Découvrir l'expertise</a>
            </div>
        </section>

        <section class="projets-gallery container">
            <h3 class="section-title" style="text-align: center; margin-bottom: 20px;">Mes Réalisations</h3>
            <div class="projets-flex">
                <div class="projet-card">
                    <img src="images/poubelle ferme.jpeg" alt="Projet Poubelle Connectée">
                    <div class="projet-info">
                        <h4>Poubelle Connectée</h4>
                        <p>Système IoT (Arduino/PHP)</p>
                    </div>
                </div>
                <div class="projet-card">
                    <img src="images/base de données.jpeg" alt="Projet base de données">
                    <div class="projet-info">
                        <h4>🗄️ Application de gestion</h4>
                        <p>SQL, Merise, C</p>
                    </div>
                </div>
                <div class="projet-card">
                    <img src="images/shema reseau.jpeg" alt="Projet reseau">
                    <div class="projet-info">
                        <h4>🌐 Simulation de réseau</h4>
                        <p>Cisco Packet Tracer</p>
                    </div>
                </div>
            </div>
            <div class="action-center">
                <a href="projets.php" class="btn-main">Voir tous les projets</a>
            </div>
        </section>

        <section class="services-overview container">
            <h3 class="section-title" style="text-align: center; margin-bottom: 20px;">Mes Services</h3>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🌐</div>
                    <h4>💻 Création de sites web</h4>
                    <p>Sites vitrines et portfolios responsives (HTML, CSS, JS).</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🔌</div>
                    <h4>🛠️ Conception de bases de données</h4>
                    <p>Analyse Merise et implémentation SQL.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">⚙️</div>
                    <h4>🌐 Réseaux informatiques</h4>
                    <p>Configuration et tests de connectivité.</p>
                </div>
            </div>
            <div class="action-center">
                <a href="contact.php" class="btn-main">Me Contacter</a>
            </div>
        </section>
    </main>

    <?php include 'composants/pied-de-page.php'; ?>

</body>
</html>