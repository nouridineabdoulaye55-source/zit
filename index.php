<?php
// index.php - Page d'accueil
require_once 'config.php';

// Vérifier si l'utilisateur est déjà connecté
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AB-SIT - Développement Web & Mobile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-buttons a {
            display: inline-block;
            padding: 10px 25px;
            margin-left: 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 600;
        }

        .btn-login {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
        }

        .btn-login:hover {
            background: white;
            color: #667eea;
        }

        .btn-register {
            background: white;
            color: #667eea;
        }

        .btn-register:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        .btn-profile {
            background: rgba(255, 255, 255, 0.3);
        }

        .btn-profile:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
        }

        .hero-content {
            max-width: 800px;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 20px;
            line-height: 1.8;
            margin-bottom: 40px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            display: inline-block;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .cta-primary {
            background: white;
            color: #667eea;
        }

        .cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .cta-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .cta-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        /* Welcome Section */
        .welcome-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            color: white;
        }

        .welcome-section h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .welcome-section p {
            font-size: 18px;
            margin-bottom: 25px;
        }

        /* Biography Section */
        .bio-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 80px 20px;
        }

        .bio-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 50px;
            flex-wrap: wrap;
        }

        .bio-image {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .bio-image img {
            width: 100%;
            max-width: 400px;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .bio-content {
            flex: 1;
            min-width: 300px;
        }

        .bio-content h2 {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 20px;
        }

        .bio-content h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }

        .bio-content p {
            font-size: 18px;
            line-height: 1.8;
            color: #555;
            text-align: justify;
        }

        /* Services Section */
        .services-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 20px;
            color: white;
        }

        .services-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .services-container h2 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 50px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s;
        }

        .service-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .service-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .service-card p {
            line-height: 1.6;
            font-size: 16px;
            opacity: 0.9;
        }

        /* Features Section */
        .features {
            background: rgba(255, 255, 255, 0.95);
            padding: 80px 20px;
        }

        .features-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features h2 {
            text-align: center;
            font-size: 36px;
            color: #333;
            margin-bottom: 50px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 22px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background: rgba(0, 0, 0, 0.3);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .footer p {
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-btn {
                width: 100%;
                max-width: 300px;
            }

            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .nav-buttons {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-buttons a {
                margin: 5px;
            }

            .bio-container {
                flex-direction: column;
                gap: 30px;
            }

            .bio-image img {
                max-width: 100%;
                height: 300px;
            }

            .bio-content h2 {
                font-size: 26px;
                text-align: center;
            }

            .bio-content h3 {
                font-size: 20px;
                text-align: center;
            }

            .bio-content p {
                font-size: 16px;
            }

            .services-container h2,
            .features h2 {
                font-size: 28px;
            }

            .service-card h3,
            .feature-card h3 {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 20px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .hero p {
                font-size: 14px;
            }

            .bio-image img {
                height: 250px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <div class="logo">🔐 AB-SIT</div>
            <div class="nav-buttons">
                <?php if ($is_logged_in): ?>
                    <a href="profile.php" class="btn-profile">Mon Profil</a>
                    <a href="logout.php" class="btn-login">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Connexion</a>
                    <a href="register.php" class="btn-register">S'inscrire</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <?php if ($is_logged_in): ?>
                <div class="welcome-section">
                    <h2>👋 Bienvenue, <?= htmlspecialchars($_SESSION['user_name']) ?> !</h2>
                    <p>Vous êtes connecté et pouvez accéder à toutes les fonctionnalités de votre compte.</p>
                    <div class="cta-buttons">
                        <a href="profile.php" class="cta-btn cta-primary">Accéder à mon profil</a>
                    </div>
                </div>
            <?php else: ?>
                <h1>Développement Web & Mobile</h1>
                <p>
                    Bienvenue sur AB-SIT, votre plateforme dédiée au développement web et mobile ! Que vous soyez passionné par la création de sites internet modernes ou la conception d'applications mobiles innovantes, vous êtes au bon endroit. Nous mettons à votre disposition les outils, les ressources et l'accompagnement nécessaires pour transformer vos idées en solutions numériques performantes.
                </p>
                <div class="cta-buttons">
                    <a href="register.php" class="cta-btn cta-primary">Créer un compte</a>
                    <a href="login.php" class="cta-btn cta-secondary">Se connecter</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Biography Section -->
    <div class="bio-section">
        <div class="bio-container">
            <div class="bio-image">
                <img src="image/l66.jpg" alt="Abdoulaye Nouridine - Développeur Web & Mobile">
            </div>
            <div class="bio-content">
                <h2>👤 Biographie Professionnelle</h2>
                <h3>Abdoulaye Nouridine</h3>
                <p>
                    Je m'appelle Abdoulaye Nouridine, stagiaire en développement web et mobile. Passionné par les technologies du numérique, je me spécialise dans la création de sites internet modernes et d'applications mobiles intuitives. Curieux, rigoureux et motivé, je m'investis pleinement dans chaque projet afin d'acquérir des compétences solides et contribuer à des solutions digitales innovantes. Mon objectif est de devenir un développeur polyvalent, capable de répondre aux besoins techniques et créatifs du monde numérique.
                </p>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="services-section">
        <div class="services-container">
            <h2>💼 Nos Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🌐</div>
                    <h3>Développement Web</h3>
                    <p>Création de sites web responsives, modernes et performants avec les dernières technologies : HTML5, CSS3, JavaScript, PHP, React.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">📱</div>
                    <h3>Applications Mobiles</h3>
                    <p>Développement d'applications mobiles natives et hybrides pour iOS et Android avec React Native, Flutter.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">🎨</div>
                    <h3>UI/UX Design</h3>
                    <p>Conception d'interfaces utilisateur intuitives et attractives pour offrir une expérience utilisateur optimale.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">🔧</div>
                    <h3>Maintenance & Support</h3>
                    <p>Maintenance continue, mises à jour de sécurité et support technique pour garantir la performance de vos projets.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features">
        <div class="features-content">
            <h2>Pourquoi nous choisir ?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Sécurité Maximale</h3>
                    <p>Vos données sont protégées par un cryptage avancé et des protocoles de sécurité de pointe conformes aux standards internationaux.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Rapide et Efficace</h3>
                    <p>Technologies modernes et optimisées pour garantir des performances exceptionnelles et une navigation fluide.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">✨</div>
                    <h3>Design Moderne</h3>
                    <p>Interfaces élégantes et intuitives, pensées pour offrir la meilleure expérience utilisateur possible.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🌐</div>
                    <h3>Responsive Design</h3>
                    <p>Sites et applications parfaitement adaptés à tous les écrans : mobile, tablette et desktop.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 AB-SIT - Abdoulaye Nouridine. Tous droits réservés.</p>
        <p>Développé avec HTML, CSS, JavaScript, PHP, React & React Native</p>
    </div>
</body>

</html>