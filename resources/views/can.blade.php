<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pack CAN 2025 - 3 Matchs de la Tunisie</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            background: #ecf0f1;
            overflow-x: hidden;
        }

        .hero-section {
            position: relative;
            height: 100vh;
            background: linear-gradient(45deg, #e74c3c, #f39c12, #27ae60, #3498db);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            overflow: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero-content {
            z-index: 2;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-title {
            font-size: 4em;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease;
        }

        .hero-subtitle {
            font-size: 1.5em;
            font-weight: 300;
            margin-bottom: 30px;
            opacity: 0.95;
            animation: fadeInUp 1s ease 0.3s both;
        }

        .hero-cta {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
            padding: 15px 40px;
            font-size: 1.2em;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease 0.6s both;
            backdrop-filter: blur(10px);
        }

        .hero-cta:hover {
            background: white;
            color: #e74c3c;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .floating-element {
            position: absolute;
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            bottom: 30%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content {
            background: white;
            position: relative;
            z-index: 3;
            padding: 60px 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 3em;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(45deg, #e74c3c, #f39c12);
            border-radius: 2px;
        }

        .timeline {
            position: relative;
            padding: 40px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, #e74c3c, #f39c12, #27ae60, #3498db);
            transform: translateX(-50%);
        }

        .timeline-item {
            display: flex;
            margin-bottom: 60px;
            position: relative;
        }

        .timeline-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .timeline-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 45%;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            position: relative;
            transform: translateY(20px);
            opacity: 0;
            animation: slideIn 0.8s ease forwards;
        }

        .timeline-item:nth-child(even) .timeline-content::before {
            right: auto;
            left: -15px;
            border-color: transparent white transparent transparent;
        }

        .timeline-content::before {
            content: '';
            position: absolute;
            top: 30px;
            right: -15px;
            border: 15px solid;
            border-color: transparent transparent transparent white;
        }

        .day-number {
            position: absolute;
            left: 50%;
            top: 20px;
            transform: translateX(-50%);
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #e74c3c, #f39c12);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2em;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10;
        }

        .day-title {
            color: #2c3e50;
            font-size: 1.4em;
            font-weight: 700;
            margin-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 10px;
        }

        .match-card {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 15px 0;
            text-align: center;
            font-weight: 600;
            font-size: 1.1em;
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
            transform: scale(1);
            transition: transform 0.3s ease;
        }

        .match-card:hover {
            transform: scale(1.05);
        }

        .activity-list {
            list-style: none;
            margin-top: 15px;
        }

        .activity-list li {
            padding: 8px 0;
            padding-left: 30px;
            position: relative;
            color: #555;
            transition: color 0.3s ease;
        }

        .activity-list li::before {
            content: '🎯';
            position: absolute;
            left: 0;
            top: 8px;
        }

        .activity-list li.optional {
            color: #95a5a6;
            font-style: italic;
        }

        .activity-list li.optional::before {
            content: '💡';
        }

        .activity-list li strong {
            color: #e74c3c;
            font-weight: 600;
        }

        @keyframes slideIn {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .info-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            margin: 60px 0;
            position: relative;
            overflow: hidden;
        }

        .info-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="70" cy="70" r="1.2" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: bgMove 20s linear infinite;
        }

        @keyframes bgMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-50px, -50px); }
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            position: relative;
            z-index: 2;
        }

        .info-card {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.2);
        }

        .info-card h3 {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 20px;
            color: #fff;
        }

        .info-card .price {
            font-size: 2.5em;
            font-weight: 800;
            color: #f1c40f;
            text-align: center;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hotel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }

        .hotel-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .hotel-card:hover {
            transform: translateY(-5px);
        }

        .hotel-header {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .hotel-body {
            padding: 20px;
            text-align: center;
        }

        .hotel-name {
            font-size: 1.2em;
            font-weight: 600;
            color: #2c3e50;
        }

        .contact-section {
            background: #2c3e50;
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .logo-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 30px;
            padding: 20px;
            background: white;
            border-radius: 50%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 40px;
        }

        .contact-card {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .contact-card h4 {
            font-size: 1.3em;
            margin-bottom: 20px;
            color: #f1c40f;
        }

        .contact-info p {
            margin: 10px 0;
            font-size: 1.1em;
        }

        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(45deg, #e74c3c, #f39c12);
            color: white;
            border: none;
            padding: 20px;
            border-radius: 50%;
            font-size: 1.5em;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            z-index: 1000;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .print-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(0,0,0,0.4);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5em;
            }
            
            .timeline::before {
                left: 30px;
            }
            
            .timeline-content {
                width: calc(100% - 80px);
                margin-left: 80px;
            }
            
            .timeline-item:nth-child(even) .timeline-content {
                margin-left: 80px;
                margin-right: 0;
            }
            
            .day-number {
                left: 30px;
            }
            
            .timeline-content::before,
            .timeline-item:nth-child(even) .timeline-content::before {
                left: -15px;
                right: auto;
                border-color: transparent white transparent transparent;
            }
            
            .section-title {
                font-size: 2em;
            }
        }

        @media print {
            .print-btn, .hero-section {
                display: none;
            }
            .main-content {
                padding-top: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title">CAN 2025</h1>
            <p class="hero-subtitle">Suivez la Tunisie au Maroc - Package Exclusif 10 Jours</p>
            <button class="hero-cta" onclick="document.querySelector('.main-content').scrollIntoView({behavior: 'smooth'})">
                Découvrir le Programme
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Program Section -->
            <div class="section-header">
                <h2 class="section-title">Programme Détaillé</h2>
                <p style="font-size: 1.2em; color: #7f8c8d; max-width: 600px; margin: 0 auto;">
                    10 jours inoubliables pour supporter l'équipe tunisienne avec 3 matchs garantis
                </p>
            </div>

            <!-- Timeline -->
            <div class="timeline">
                <!-- Jour 1 -->
                <div class="timeline-item">
                    <div class="day-number">1</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Lundi 22 décembre 2025 — Arrivée au Maroc</h3>
                        <ul class="activity-list">
                            <li>Arrivée à l'aéroport</li>
                            <li>Accueil et transfert vers votre hôtel 3*/4*</li>
                            <li>Installation et temps libre</li>
                            <li>Dîner libre</li>
                            <li><strong>Nuit à Rabat</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Jour 2 -->
                <div class="timeline-item">
                    <div class="day-number">2</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Mardi 23 décembre 2025 — Match à Rabat</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li>Matinée libre</li>
                            <li>Transfert vers le stade en après-midi</li>
                            <li>Retour à l'hôtel après le match</li>
                            <li><strong>Nuit à Rabat</strong></li>
                        </ul>
                        <div class="match-card">
                            ⚽ MATCH: Tunisie VS Ouganda
                        </div>
                    </div>
                </div>

                <!-- Jour 3 -->
                <div class="timeline-item">
                    <div class="day-number">3</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Mercredi 24 décembre 2025 — Excursion Rabat</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li class="optional">Excursion guidée (optionnelle) pour découvrir Rabat</li>
                            <li class="optional">Tour Hassan & Mausolée Mohammed V</li>
                            <li class="optional">Kasbah des Oudayas</li>
                            <li class="optional">Médina traditionnelle & centre-ville</li>
                            <li>Déjeuner libre</li>
                            <li><strong>Nuit à Rabat</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Jour 4 -->
                <div class="timeline-item">
                    <div class="day-number">4</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Jeudi 25 décembre 2025 — Excursion Casablanca</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li class="optional">Excursion (optionnelle) à Casablanca</li>
                            <li class="optional">Mosquée Hassan II</li>
                            <li class="optional">Corniche d'Aïn Diab</li>
                            <li class="optional">Quartier des Habous & centre-ville</li>
                            <li>Déjeuner libre à Casablanca</li>
                            <li><strong>Nuit à Rabat</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Jour 5 -->
                <div class="timeline-item">
                    <div class="day-number">5</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Vendredi 26 décembre 2025 — Transfert vers Fès</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li>Transfert en autocar vers Fès</li>
                            <li>Arrivée et installation à l'hôtel</li>
                            <li>Temps libre</li>
                            <li>Dîner libre</li>
                            <li><strong>Nuit à Fès</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Jour 6 -->
                <div class="timeline-item">
                    <div class="day-number">6</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Samedi 27 décembre 2025 — Match à Fès</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li>Matinée libre</li>
                            <li>Transfert vers le stade en après-midi</li>
                            <li>Retour à l'hôtel</li>
                            <li><strong>Nuit à Fès</strong></li>
                        </ul>
                        <div class="match-card">
                            ⚽ MATCH: Tunisie VS Nigeria
                        </div>
                    </div>
                </div>

                <!-- Jour 7 -->
                <div class="timeline-item">
                    <div class="day-number">7</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Dimanche 28 décembre 2025 — Visite de Fès</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li class="optional">Excursion guidée (optionnelle) pour explorer Fès</li>
                            <li class="optional">Médina classée à l'UNESCO</li>
                            <li class="optional">Tanneries</li>
                            <li class="optional">Medersa Bou Inania</li>
                            <li class="optional">Artisanat local (cuir, cuivre, poterie)</li>
                            <li>Déjeuner libre</li>
                            <li><strong>Nuit à Fès</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Jour 8 -->
                <div class="timeline-item">
                    <div class="day-number">8</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Lundi 29 décembre 2025 — Retour à Rabat</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li>Transfert retour à Rabat</li>
                            <li>Arrivée et installation à l'hôtel</li>
                            <li>Temps libre pour repos ou shopping</li>
                            <li><strong>Nuit à Rabat</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Jour 9 -->
                <div class="timeline-item">
                    <div class="day-number">9</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Mardi 30 décembre 2025 — Match à Rabat</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li>Journée libre</li>
                            <li>Transfert vers le stade en soirée</li>
                            <li>Retour à l'hôtel</li>
                            <li><strong>Nuit à Rabat</strong></li>
                        </ul>
                        <div class="match-card">
                            ⚽ MATCH: Tunisie VS Tanzanie
                        </div>
                    </div>
                </div>

                <!-- Jour 10 -->
                <div class="timeline-item">
                    <div class="day-number">10</div>
                    <div class="timeline-content">
                        <h3 class="day-title">Mercredi 31 décembre 2025 — Départ</h3>
                        <ul class="activity-list">
                            <li>Petit-déjeuner à l'hôtel</li>
                            <li>Transfert à l'aéroport selon vos horaires de vol</li>
                            <li><strong>Fin de nos services</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="container">
            <div class="info-grid">
                <!-- Pricing Card -->
                <div class="info-card">
                    <h3>💰 Tarification</h3>
                    <div class="price">15 700 MAD</div>
                    <p style="text-align: center; margin-bottom: 20px;"><strong>par personne en chambre double</strong></p>
                    <p style="font-size: 0.9em; text-align: center; opacity: 0.8;">
                        Tarif valable pour un groupe de 15 personnes minimum.<br>
                        Ajustement tarifaire si nombre inférieur.
                    </p>
                    <div style="background: rgba(255,255,255,0.2); padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center;">
                        <strong>Pack Excursions (optionnelles): 900 DH</strong><br>
                        <small>Rabat • Casablanca • Fès</small>
                    </div>
                </div>

                <!-- Hotels Card -->
                <div class="info-card">
                    <h3>🏨 Hébergements</h3>
                    <div class="hotel-grid">
                        <div class="hotel-card">
                            <div class="hotel-header">
                                <h4>Rabat</h4>
                            </div>
                            <div class="hotel-body">
                                <div class="hotel-name">Ibis Agdal 3*</div>
                            </div>
                        </div>
                        <div class="hotel-card">
                            <div class="hotel-header">
                                <h4>Fès</h4>
                            </div>
                            <div class="hotel-body">
                                <div class="hotel-name">Barceló Fès Medina 4*</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Includes/Excludes -->
                <div class="info-card">
                    <h3>📋 Prestations</h3>
                    <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 10px; margin-bottom: 15px;">
                        <h4 style="color: #2ecc71; margin-bottom: 10px;">✅ Inclus</h4>
                        <ul style="list-style: none; font-size: 0.9em;">
                            <li>• Hébergement avec petit-déjeuner</li>
                            <li>• Tous les transferts</li>
                            <li>• Accompagnement sur place</li>
                            <li>• Ambiance entre supporters</li>
                        </ul>
                    </div>
                    <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 10px;">
                        <h4 style="color: #e74c3c; margin-bottom: 10px;">❌ Non inclus</h4>
                        <ul style="list-style: none; font-size: 0.9em;">
                            <li>• Billets d'avion</li>
                            <li>• Déjeuners et dîners</li>
                            <li>• Billets de match (à confirmer)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="contact-section">
        <div class="container">
            <div class="logo-container">
                 <img style="width: 104px;" class="d-block w-100 slider-pc" alt="CAN 2025" loading="lazy" 
                         src="assets/images/brand/logoOle2025.jpeg" data-holder-rendered="true">
            </div>

            <h2 style="font-size: 2.5em; margin-bottom: 20px; color: #f1c40f;">Contactez Olé Voyages</h2>
            <p style="font-size: 1.2em; margin-bottom: 40px; opacity: 0.9;">Votre partenaire pour une expérience CAN 2025 inoubliable</p>

            <div class="contact-grid">
                <div class="contact-card">
                    <h4>📧 Emails</h4>
                    <div class="contact-info">
                        <p>contact@olevoyages.ma</p>
                        <p>booking@olevoyages.ma</p>
                    </div>
                </div>
                
                <div class="contact-card">
                    <h4>📱 Téléphones</h4>
                    <div class="contact-info">
                        <p>+212 0522 236 465</p>
                        <p>+212 0661 683 641</p>
                        <p>+212 0661 577 450</p>
                    </div>
                </div>
            </div>

            <div style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.2);">
                <h3 style="font-size: 2em; margin-bottom: 15px;">🇹🇳 Allez les Aigles de Carthage ! 🇲🇦</h3>
                <p style="font-size: 1.1em; opacity: 0.8;">CAN 2025 - Une aventure exceptionnelle au Royaume du Maroc</p>
            </div>
        </div>
    </div>

    

    
</body>
</html>