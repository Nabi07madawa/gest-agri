<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GestAgri - Gestion Agricole</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8faf5;
            color: #1a2e05;
            overflow-x: hidden;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e8f0dc;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            font-size: 1.5rem;
            color: #009A44;
        }
        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            color: #009A44;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-links a {
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: #009A44; }
        .btn-admin {
            background: linear-gradient(135deg, #009A44, #006B2D);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 15px rgba(0, 154, 68, 0.3);
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 154, 68, 0.4);
        }

        /* Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(0, 154, 68, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            width: 100%;
        }
        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            color: #1a2e05;
        }
        .hero-text h1 span {
            background: linear-gradient(135deg, #FF8200, #009A44);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-text p {
            font-size: 1.2rem;
            color: #5a6c4a;
            line-height: 1.7;
            margin-bottom: 2rem;
        }
        .hero-buttons {
            display: flex;
            gap: 1rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #009A44, #006B2D);
            color: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 154, 68, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 154, 68, 0.4);
        }
        .btn-secondary {
            background: white;
            color: #009A44;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            border: 2px solid #d4e8c8;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-secondary:hover {
            border-color: #009A44;
            background: #f0f8ec;
        }

        /* Stats Hero */
        .hero-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            border: 1px solid #e8f0dc;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .stat-card:nth-child(1) .icon { background: #e8f5e0; }
        .stat-card:nth-child(2) .icon { background: #fef3c7; }
        .stat-card:nth-child(3) .icon { background: #dbeafe; }
        .stat-card:nth-child(4) .icon { background: #fce7f3; }
        .stat-card h3 {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a2e05;
        }

        /* Features */
        .features {
            padding: 6rem 2rem;
            background: white;
        }
        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a2e05;
            margin-bottom: 1rem;
        }
        .section-title p {
            font-size: 1.1rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }
        .feature-card {
            background: #f8faf5;
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid #e8f0dc;
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 154, 68, 0.1);
            border-color: #009A44;
        }
        .feature-card .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #e8f5e0, #ffecd2);
        }
        .feature-card h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1a2e05;
            margin-bottom: 0.75rem;
        }
        .feature-card p {
            color: #6b7280;
            line-height: 1.6;
        }

        /* Partners */
        .partners {
            padding: 6rem 2rem;
            background: #f8faf5;
        }
        .partners-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .partners-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            margin-top: 3rem;
        }
        .partner-badge {
            background: white;
            padding: 1.2rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            color: #009A44;
            border: 1px solid #e8f0dc;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: all 0.3s;
        }
        .partner-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 154, 68, 0.1);
        }

        /* Footer */
        footer {
            background: #1a2e05;
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
        }
        .footer-flag {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, #FF8200 33%, #FFFFFF 33%, #FFFFFF 66%, #009A44 66%);
        }
        footer p {
            opacity: 0.7;
            font-size: 0.9rem;
        }
        footer .footer-brand {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content { grid-template-columns: 1fr; }
            .hero-text h1 { font-size: 2.5rem; }
            .features-grid { grid-template-columns: 1fr; }
            .hero-stats { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
            .hero-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="{{ asset('logo.svg') }}" alt="GestAgri" height="50">
        </div>
        <nav class="nav-links">
            <a href="#features">Fonctionnalités</a>
            <a href="#partenaires">Partenaires</a>
            <a href="/portail/login" style="color:#FF8200;font-weight:600;">Portail Producteur</a>
            <a href="/admin" class="btn-admin">Administration</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Gérez votre <span>exploitation agricole</span> en toute simplicité</h1>
                <p>
                    Plateforme complète de gestion agricole : producteurs, parcelles, intrants, productions et coopératives. Optimisez votre rendement et suivez vos activités en temps réel.
                </p>
                <div class="hero-buttons">
                    <a href="/admin" class="btn-primary">
                        Accéder au tableau de bord &#8594;
                    </a>
                    <a href="#features" class="btn-secondary">
                        Découvrir les modules
                    </a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat-card">
                    <div class="icon">&#128104;&#8205;&#127806;</div>
                    <h3>Producteurs</h3>
                    <div class="value">Gestion</div>
                </div>
                <div class="stat-card">
                    <div class="icon">&#127758;</div>
                    <h3>Parcelles</h3>
                    <div class="value">Suivi</div>
                </div>
                <div class="stat-card">
                    <div class="icon">&#129514;</div>
                    <h3>Intrants</h3>
                    <div class="value">Stock</div>
                </div>
                <div class="stat-card">
                    <div class="icon">&#127805;</div>
                    <h3>Productions</h3>
                    <div class="value">Récoltes</div>
                </div>
            </div>
        </div>
    </section>

    <section class="features" id="features">
        <div class="features-container">
            <div class="section-title">
                <h2>Modules de gestion</h2>
                <p>Une suite complète d'outils pour piloter votre activité agricole de bout en bout</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">&#128104;&#8205;&#127806;</div>
                    <h3>Gestion des Producteurs</h3>
                    <p>Enregistrez et suivez tous vos producteurs, leurs informations personnelles et leur rattachement aux coopératives.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">&#127758;</div>
                    <h3>Gestion des Parcelles</h3>
                    <p>Cartographiez vos parcelles, suivez les superficies, les cultures et la localisation de chaque exploitation.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">&#129514;</div>
                    <h3>Gestion des Intrants</h3>
                    <p>Gérez vos stocks d'engrais, pesticides et semences. Suivez les prix et les fournisseurs.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">&#127805;</div>
                    <h3>Gestion des Productions</h3>
                    <p>Enregistrez les récoltes par campagne, suivez les rendements et analysez la productivité.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">&#127970;</div>
                    <h3>Gestion des Coopératives</h3>
                    <p>Organisez vos coopératives, leurs membres et facilitez la coordination des activités collectives.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">&#129309;</div>
                    <h3>Gestion des Partenaires</h3>
                    <p>Centralisez les informations de vos partenaires : CNRA, FIRCA, ANADER et fournisseurs d'engrais.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="partners" id="partenaires">
        <div class="partners-container">
            <div class="section-title">
                <h2>Nos Partenaires</h2>
                <p>Un écosystème de partenaires pour accompagner les producteurs</p>
            </div>
            <div class="partners-grid">
                <div class="partner-badge">&#127891; CNRA</div>
                <div class="partner-badge">&#128176; FIRCA</div>
                <div class="partner-badge">&#127793; ANADER</div>
                <div class="partner-badge">&#127981; AIS Plants</div>
                <div class="partner-badge">&#9879;&#65039; Fournisseurs d'engrais</div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-flag"></div>
        <p class="footer-brand">GestAgri - Agri-Finance</p>
        <p>&copy; {{ date('Y') }} - Plateforme de Gestion Agricole. Tous droits réservés.</p>
        <p style="margin-top: 0.5rem; opacity: 0.5; font-size: 0.8rem;">République de Côte d'Ivoire</p>
    </footer>
</body>
</html>
