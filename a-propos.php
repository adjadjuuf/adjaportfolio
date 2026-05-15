<?php require 'fonctions.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'Univers d'Adja | Software Engineer</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700;1,900&family=Inter:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">
    
    <style>
        :root {
            --bg-vanilla: #D8C5B4;
            --mauve-old: #683844;
            --rose-copper: #B77D84;
            --temptress: #422133;
            --white: #ffffff;
            --text-dark: #331a22;
        }

        .about-intro { padding: clamp(40px, 10vw, 80px) 0; }
        .about-intro-grid { display: grid; grid-template-columns: 1fr 1.3fr; gap: clamp(30px, 5vw, 60px); align-items: center; }
        .about-subtitle { color: var(--rose-copper); text-transform: uppercase; letter-spacing: 5px; font-weight: 700; font-size: 0.75rem; display: block; margin-bottom: 20px; }
        .about-main-title { font-family: 'Playfair Display'; font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 900; line-height: 1.1; color: var(--mauve-old); margin-bottom: 30px; }
        .about-main-title em { font-style: italic; color: var(--temptress); }
        
        .image-wrapper { position: relative; width: 100%; max-width: 400px; margin: 0 auto; }
        .profile-img { width: 100%; z-index: 2; position: relative; border-radius: 4px; display: block; }
        .image-accent { position: absolute; width: 100%; height: 100%; border: 3px solid var(--rose-copper); top: 15px; left: -15px; z-index: 1; }

        .web-universe { background-color: var(--temptress); padding: 80px 0; color: var(--bg-vanilla); margin: 40px 0; }
        .universe-bg-text { font-family: 'Playfair Display'; font-size: clamp(2.5rem, 8vw, 6rem); font-weight: 900; color: var(--white); opacity: 0.1; letter-spacing: 5px; text-align: center; }
        .universe-gallery { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; height: 450px; }
        .universe-item { position: relative; overflow: hidden; border-radius: 4px; }
        .universe-item img { width: 100%; height: 100%; object-fit: cover; transition: 1s ease; }
        .universe-item:hover img { transform: scale(1.05); }
        .universe-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); display: flex; align-items: center; justify-content: center; opacity: 0; transition: 0.4s; }
        .universe-item:hover .universe-overlay { opacity: 1; }
        .universe-overlay span { border: 1px solid var(--white); padding: 8px 16px; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; }

        .skills-showcase { padding: 80px 0; }
        .skills-title { font-family: 'Playfair Display'; font-size: 2.5rem; color: var(--mauve-old); margin-bottom: 50px; text-align: center; }
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        .skill-card { background: rgba(255, 255, 255, 0.4); padding: 50px 30px; border-radius: 4px; position: relative; transition: 0.4s ease; border: 1px solid rgba(104, 56, 68, 0.08); }
        .skill-card:hover { transform: translateY(-10px); background: var(--white); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05); }
        .skill-number { font-family: 'Playfair Display'; font-size: 3.5rem; color: var(--rose-copper); opacity: 0.2; position: absolute; top: 10px; right: 25px; }
        .skill-card h4 { font-weight: 800; margin-bottom: 15px; color: var(--temptress); text-transform: uppercase; display: flex; align-items: center; gap: 8px; }

        @media (max-width: 850px) {
            .about-intro-grid { grid-template-columns: 1fr; text-align: center; }
            .universe-gallery { grid-template-columns: 1fr; height: auto; }
            .universe-item { height: 280px; }
            .skill-card h4 { justify-content: center; }
        }
    </style>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="vanilla-theme">

    <?php include 'composants/navigation.php'; ?>

    <main>
        <section class="about-intro container">
            <div class="about-intro-grid">
                <div class="about-intro-text">
                    <span class="about-subtitle">Adja Ndew Diouf</span>
                    <h2 class="about-main-title">L'art de fusionner le <em>logiciel</em> et le <em>matériel</em>.</h2>
                    <p>Je suis une étudiante en ingénierie logicielle et administration réseau basée à Dakar, animée par
                        une passion pour la création de systèmes numériques intelligents et performants.
                        <br><br>
                        Entre développement web et systèmes embarqués, je construis des solutions qui relient le
                        logiciel au monde réel, en combinant logique, rigueur et créativité.
                        <br><br>
                        Mon expérience inclut la programmation en C, JavaScript et les technologies web (HTML, CSS),
                        ainsi que la réalisation de projets IoT avec Arduino et ESP32. J’accorde une importance particulière 
                        à la conception structurée des systèmes, notamment à travers l’utilisation de la méthode Merise.</p>
                </div>
                <div class="image-wrapper">
                    <img src="images/mon portrait.jpeg" alt="Portrait de Adja" class="profile-img">
                    <div class="image-accent"></div>
                </div>
            </div>
        </section>

        <section class="web-universe">
            <div class="container">
                <div class="universe-header">
                    <h2 class="universe-bg-text">MON UNIVERS</h2>
                </div>
                <div class="universe-gallery">
                    <div class="universe-item">
                        <img src="images/esthetique.jpeg" alt="Esthétique">
                        <div class="universe-overlay"><span>Esthétique</span></div>
                    </div>
                    <div class="universe-item">
                        <img src="images/code pur.jpeg" alt="Code">
                        <div class="universe-overlay"><span>Code Pur</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="skills-showcase container">
            <h2 class="skills-title">Expertise Technique</h2>
            <div class="skills-grid">
                <div class="skill-card">
                    <div class="skill-number">01</div>
                    <h4>💻 Développement Web</h4>
                    <p>Interfaces modernes et responsives en HTML, CSS et PHP. Focus sur l'expérience utilisateur et
                        l'élégance du design.</p>
                </div>
                <div class="skill-card">
                    <div class="skill-number">02</div>
                    <h4>⚙️ Programmation</h4>
                    <p>Logique algorithmique robuste en C et Java. Maîtrise des microcontrôleurs robustes comme Arduino
                        et ESP32.</p>
                </div>
                <div class="skill-card">
                    <div class="skill-number">03</div>
                    <h4>🌐 Systèmes & Réseaux</h4>
                    <p>Virtualisation avec VMware, administration Windows Server et modélisation de données avec la
                        méthode Merise.</p>
                </div>
            </div>
        </section>
    </main>

    <?php include 'composants/pied-de-page.php'; ?>

</body>
</html>