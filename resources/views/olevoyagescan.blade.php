@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Morocco DMC - Coupe du Monde 2026",'urlnom'=>'Coupe du Monde 2026','pays'=>App\Pays::all()])

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background: linear-gradient(135deg, #27398f 0%, #3F51B5 100%);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Language Switcher */
    .lang-switcher {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 30px;
        padding: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px);
    }

    .lang-btn {
        background: none;
        border: none;
        padding: 8px 16px;
        margin: 0 2px;
        border-radius: 20px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
        color: #666;
        text-decoration: none;
        display: inline-block;
    }

    .lang-btn.active {
        background: #ff5941;
        color: white;
        box-shadow: 0 2px 8px rgba(211, 84, 0, 0.3);
    }

    .lang-btn:hover {
        background: rgba(211, 84, 0, 0.1);
    }

    /* Slider */
    .slider-pc {
        height: 500px;
        object-fit: cover;
    }

    .carousel-item {
        position: relative;
    }

    .carousel-caption-custom {
        position: absolute;
        top: 50%;
        left: 78%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.6);
        color: white;
        padding: 20px 30px;
        border-radius: 10px;
        text-align: center;
        backdrop-filter: blur(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .carousel-caption-custom h2 {
        font-size: 2.2rem;
        font-weight: bold;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    }

    .carousel-caption-custom p {
        font-size: 1.1rem;
        margin-bottom: 20px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
    }

    .cta-button {
        display: inline-block;
        background: #ff5941;
        color: white;
        padding: 12px 32px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(211, 84, 0, 0.3);
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(211, 84, 0, 0.4);
        color: white;
    }

    /* Section Title */
    .section-title {
        text-align: center;
        font-size: 2.5rem;
        color: #27398f;
        margin-bottom: 1rem;
        position: relative;
    }

    .section-title::after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: #ff5941;
        margin: 1rem auto;
        border-radius: 2px;
    }

    /* Legal mention */
    .legal-mention {
        text-align: center;
        font-size: 0.95rem;
        color: #888;
        font-style: italic;
        margin-bottom: 2rem;
        padding: 0.5rem 1rem;
        display: inline-block;
        background: #fff8f6;
        border-radius: 0 6px 6px 0;
    }

    .legal-wrap {
        text-align: center;
        margin-bottom: 2rem;
    }

    /* Intro Section */
    .intro-section {
        background: white;
        padding: 5rem 0 3rem;
    }

    .intro-text {
        font-size: 1.15rem;
        line-height: 1.9;
        color: #555;
        max-width: 850px;
        margin: 0 auto 2rem;
        text-align: center;
    }

    /* Client Types */
    .client-types {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 3rem 0;
        border-radius: 15px;
        margin: 3rem 0;
    }

    .client-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .client-card {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .client-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    .client-card h4 {
        color: #27398f;
        margin-bottom: 0.5rem;
        font-size: 1.05rem;
    }

    .client-card p {
        color: #666;
        font-size: 0.95rem;
    }

    /* Packs Section */
    .packs-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 5rem 0;
    }

    .packs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2.5rem;
        margin-top: 3rem;
    }

    .pack-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        position: relative;
        display: flex;
        flex-direction: column;
    }

    .pack-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    }

    .pack-header {
        background: linear-gradient(135deg, #27398f 0%, #3F51B5 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .pack-header::before {
        content: '⚽';
        position: absolute;
        top: -10px;
        right: -10px;
        font-size: 5rem;
        opacity: 0.08;
    }

    .pack-badge {
        background: #ff5941;
        color: white;
        font-size: 0.8rem;
        font-weight: bold;
        padding: 4px 14px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 1rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .pack-title {
        font-size: 1.4rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .pack-subtitle {
        font-size: 0.95rem;
        opacity: 0.85;
        margin-bottom: 0;
    }

    .pack-price-bar {
        background: #ff5941;
        color: white;
        text-align: center;
        padding: 1rem;
        font-size: 1.6rem;
        font-weight: bold;
        letter-spacing: 0.02em;
    }

    .pack-price-bar span {
        font-size: 1rem;
        opacity: 0.85;
        font-weight: normal;
    }

    .pack-body {
        padding: 2rem;
        flex: 1;
    }

    .pack-duration {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        justify-content: center;
    }

    .pack-duration-item {
        background: #f0f4ff;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        text-align: center;
        font-size: 0.9rem;
        color: #27398f;
        font-weight: 600;
    }

    .pack-duration-item i {
        display: block;
        font-style: normal;
        font-size: 1.2rem;
        margin-bottom: 2px;
    }

    .pack-features {
        list-style: none;
        color: #555;
    }

    .pack-features li {
        padding: 0.4rem 0;
        padding-left: 1.8rem;
        position: relative;
        font-size: 0.98rem;
        border-bottom: 1px solid #f2f2f2;
    }

    .pack-features li:last-child {
        border-bottom: none;
    }

    .pack-features li::before {
        content: '✔';
        position: absolute;
        left: 0;
        color: #27ae60;
        font-weight: bold;
    }

    .pack-cta {
        padding: 0 2rem 2rem;
    }

    .pack-btn {
        display: block;
        background: linear-gradient(135deg, #27398f 0%, #3F51B5 100%);
        color: white;
        text-align: center;
        padding: 14px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(39, 57, 143, 0.3);
    }

    .pack-btn:hover {
        background: linear-gradient(135deg, #ff5941 0%, #e74c3c 100%);
        box-shadow: 0 6px 20px rgba(255, 89, 65, 0.4);
        color: white;
        transform: translateY(-2px);
    }

    /* Included/Excluded Section */
    .inclus-section {
        background: white;
        padding: 5rem 0;
    }

    .inclus-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-top: 3rem;
    }

    .inclus-card {
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .inclus-card.yes {
        background: linear-gradient(135deg, #e8f8f0 0%, #d4f0e4 100%);
        border-left: 5px solid #27ae60;
    }

    .inclus-card.no {
        background: linear-gradient(135deg, #fff5f5 0%, #fde8e8 100%);
        border-left: 5px solid #e74c3c;
    }

    .inclus-card h3 {
        font-size: 1.4rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .inclus-card.yes h3 { color: #27ae60; }
    .inclus-card.no h3 { color: #e74c3c; }

    .inclus-list {
        list-style: none;
    }

    .inclus-list li {
        padding: 0.5rem 0;
        padding-left: 2rem;
        position: relative;
        font-size: 1rem;
        color: #444;
        border-bottom: 1px solid rgba(0,0,0,0.06);
    }

    .inclus-list li:last-child { border-bottom: none; }

    .inclus-card.yes .inclus-list li::before {
        content: '✔';
        position: absolute;
        left: 0;
        color: #27ae60;
        font-weight: bold;
    }

    .inclus-card.no .inclus-list li::before {
        content: '✗';
        position: absolute;
        left: 0;
        color: #e74c3c;
        font-weight: bold;
    }

    /* Why Choose */
    .why-choose {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 5rem 0;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .feature {
        text-align: center;
        padding: 2rem;
        border-radius: 15px;
        background: linear-gradient(135deg, #27398f 0%, #3F51B5 100%);
        color: white;
        transition: all 0.3s ease;
    }

    .feature:hover {
        transform: scale(1.05);
    }

    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }

    .feature h3 {
        margin-bottom: 0.8rem;
        font-size: 1.1rem;
    }

    .feature p {
        font-size: 0.95rem;
        opacity: 0.9;
    }

    /* Contact Section */
    .contact {
        background: linear-gradient(135deg, #27398f 0%, #3F51B5 100%);
        color: white;
        padding: 4rem 0;
        text-align: center;
    }

    .contact h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .contact > .container > p {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 2rem;
    }

    .contact-form-style {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 15px;
        padding: 2.5rem;
        max-width: 700px;
        margin: 0 auto;
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .contact-form-style .form-control {
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.3);
        background: rgba(255,255,255,0.12);
        color: white;
        padding: 12px 16px;
        margin-bottom: 1rem;
    }

    .contact-form-style .form-control::placeholder {
        color: rgba(255,255,255,0.65);
    }

    .contact-form-style .form-control:focus {
        background: rgba(255,255,255,0.18);
        border-color: #ff5941;
        box-shadow: 0 0 0 3px rgba(255,89,65,0.2);
        color: white;
    }

    .contact-form-style .btn-primary {
        background: #ff5941 !important;
        border: none;
        padding: 14px;
        font-size: 1rem;
        font-weight: bold;
        border-radius: 8px;
        transition: all 0.3s ease;
        width: 100%;
        cursor: pointer;
    }

    .contact-form-style .btn-primary:hover {
        background: #e04428 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255,89,65,0.4);
    }

    .contact-details {
        display: flex;
        justify-content: center;
        gap: 2.5rem;
        margin-top: 2.5rem;
        flex-wrap: wrap;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.05rem;
        color: rgba(255,255,255,0.9);
    }

    .contact-item a {
        color: #ffc3b9;
        text-decoration: none;
    }

    .contact-item a:hover {
        color: white;
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease;
    }

    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .carousel-caption-custom {
            left: 50%;
            width: 90%;
        }

        .carousel-caption-custom h2 {
            font-size: 1.5rem;
        }

        .inclus-grid {
            grid-template-columns: 1fr;
        }

        .packs-grid {
            grid-template-columns: 1fr;
        }

        .section-title {
            font-size: 1.8rem;
        }

        .lang-switcher {
            top: 10px;
            right: 10px;
            padding: 6px;
        }

        .lang-btn {
            padding: 6px 12px;
            font-size: 0.9rem;
        }
    }
</style>

</head>
<body>

 

<!-- Hero Slider -->
<section>
    <div id="Slider" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100 slider-pc" alt="Coupe du Monde 2026 Maroc" loading="lazy"
                     src="assets/images/brand/worldcup2026.png" data-holder-rendered="true">
               <!-- <div class="carousel-caption-custom">
                    <h2>Coupe du Monde 2026 🏆</h2>
                    <p>Vivez la passion du football avec les Lions de l'Atlas</p>
                    <a href="#packs" class="cta-button">Voir les Packs</a>
                </div>-->
            </div>
        </div>
    </div>
</section>

<!-- Introduction Section -->
<section class="intro-section" id="worldcup2026">
    <div class="container">
        <h1 class="section-title">Voyage Coupe du Monde 2026 Maroc</h1>
        <p style="text-align:center; font-size:1.2rem; color:#ff5941; font-weight:600; margin-bottom:1.5rem;">Packs supporters USA – Au départ du Maroc</p>

        <p class="intro-text">
            Vivez la passion du football aux côtés des <strong>Lions de l'Atlas</strong> avec nos packs exclusifs au départ du Maroc incluant vols, hôtels et accès aux matchs. Olé Voyages vous accompagne pour une expérience inoubliable lors de la Coupe du Monde 2026 aux États-Unis.
        </p>

        <div class="">
            <b class="legal-mention">  Voyage organisé de manière indépendante, non affilié à un organisme officiel</b>
        </div>

        <div class="client-types">
            <div class="container">
                <h3 style="text-align: center; color: #27398f; margin-bottom: 2rem;">Nous travaillons avec</h3>
                <div class="client-grid">
                    <div class="client-card fade-in">
                        <h4>Supporters Fans</h4>
                        <p>Fans des Lions de l'Atlas et du football africain</p>
                    </div>
                    <div class="client-card fade-in">
                        <h4> Agences & Tour-opérateurs</h4>
                        <p>Partenaires internationaux cherchant une expertise locale</p>
                    </div>
                    <div class="client-card fade-in">
                        <h4> Clients Corporatifs</h4>
                        <p>Sponsors, fédérations, entreprises et médias</p>
                    </div>
                    <div class="client-card fade-in">
                        <h4> Groupes & Familles</h4>
                        <p>Voyages en groupe alliant sport et tourisme</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Packs Section -->
<section class="packs-section" id="packs">
    <div class="container">
        <h2 class="section-title">Nos Packs Coupe du Monde 2026</h2>
        <p style="text-align:center; color:#666; font-size:1.05rem; margin-bottom:0;">
            3 formules disponibles pour vivre l'expérience USA en fanfare
        </p>

        <div class="packs-grid">

            <!-- Pack 1 -->
            <div class="pack-card fade-in">
                <div class="pack-header">
                    <div class="pack-badge">Pack Essentiel</div>
                    <div class="pack-title">Pack 1 Match – New York</div>
                    <div class="pack-subtitle">Découvrez la grande pomme pendant la Coupe du Monde</div>
                </div>
                <div class="pack-price-bar">
                    42 000 MAD <span>/ personne</span>
                </div>
                <div class="pack-body">
                    <div class="pack-duration">
                        <div class="pack-duration-item">
                            <i>📅</i> 4 Jours
                        </div>
                        <div class="pack-duration-item">
                            <i>🏨</i> 3 Nuits
                        </div>
                        <div class="pack-duration-item">
                            <i>⚽</i> 1 Match
                        </div>
                    </div>
                    <ul class="pack-features">
                        <li>Vol aller-retour Maroc → New York</li>
                        <li>Hôtel 4★ à New York</li>
                        <li>1 billet de match officiel</li>
                        <li>Transferts aéroport ↔ hôtel ↔ stade</li>
                        <li>Assistance Olé Voyages sur place</li>
                        <li>Visite de New York incluse</li>
                    </ul>
                </div>
                <div class="pack-cta">
                    <a href="#contact" class="pack-btn">Réserver ce pack</a>
                </div>
            </div>

            <!-- Pack 2 -->
            <div class="pack-card fade-in" style="transform: scale(1.03); z-index:2;">
                <div class="pack-header" style="background: linear-gradient(135deg, #c0392b, #e74c3c);">
                    <div class="pack-badge" style="background:#27398f;">⭐ Best Seller</div>
                    <div class="pack-title">Pack 2 Matchs – New York & Boston</div>
                    <div class="pack-subtitle">Deux villes emblématiques, deux matchs de légende</div>
                </div>
                <div class="pack-price-bar" style="background: linear-gradient(135deg, #c0392b, #e74c3c);">
                    69 000 MAD <span>/ personne</span>
                </div>
                <div class="pack-body">
                    <div class="pack-duration">
                        <div class="pack-duration-item">
                            <i>📅</i> 9 Jours
                        </div>
                        <div class="pack-duration-item">
                            <i>🏨</i> 8 Nuits
                        </div>
                        <div class="pack-duration-item">
                            <i>⚽</i> 2 Matchs
                        </div>
                    </div>
                    <ul class="pack-features">
                        <li>Vol aller-retour Maroc → USA</li>
                        <li>Hôtels 4★ New York + Boston</li>
                        <li>2 billets de matchs officiels</li>
                        <li>Transferts inter-villes inclus</li>
                        <li>Assistance Olé Voyages sur place</li>
                        <li>Visites guidées des deux villes</li>
                        <li>Programme supporter personnalisé</li>
                    </ul>
                </div>
                <div class="pack-cta">
                    <a href="https://olevoyages.ma/tour/709" class="pack-btn" style="background: linear-gradient(135deg, #c0392b, #e74c3c);">Réserver ce pack</a>
                </div>
            </div>

            <!-- Pack 3 -->
            <div class="pack-card fade-in">
                <div class="pack-header" style="background: linear-gradient(135deg, #1a472a, #2d6a4f);">
                    <div class="pack-badge" style="background:#ff5941;">Pack Premium</div>
                    <div class="pack-title">Pack 3 Matchs – NY, Boston & Atlanta</div>
                    <div class="pack-subtitle">L'expérience complète Coupe du Monde 2026</div>
                </div>
                <div class="pack-price-bar" style="background: linear-gradient(135deg, #1a472a, #2d6a4f);">
                    89 800 MAD <span>/ personne</span>
                </div>
                <div class="pack-body">
                    <div class="pack-duration">
                        <div class="pack-duration-item">
                            <i>📅</i> 14 Jours
                        </div>
                        <div class="pack-duration-item">
                            <i>🏨</i> 13 Nuits
                        </div>
                        <div class="pack-duration-item">
                            <i>⚽</i> 3 Matchs
                        </div>
                    </div>
                    <ul class="pack-features">
                        <li>Vol aller-retour Maroc → USA</li>
                        <li>Hôtels 4★ dans les 3 villes</li>
                        <li>3 billets de matchs officiels</li>
                        <li>Transferts entre toutes les villes</li>
                        <li>Assistance Olé Voyages dédiée</li>
                        <li>Visites guidées New York, Boston, Atlanta</li>
                        <li>Programme VIP supporters</li>
                        <li>Accueil & encadrement premium</li>
                    </ul>
                </div>
                <div class="pack-cta">
                    <a href="#contact" class="pack-btn" style="background: linear-gradient(135deg, #1a472a, #2d6a4f);">Réserver ce pack</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Inclus / Non inclus -->
<section class="inclus-section">
    <div class="container">
        <h2 class="section-title">Ce qui est inclus</h2>
        <div class="inclus-grid">
            <div class="inclus-card yes fade-in">
                <h3>✅ Inclus dans tous les packs</h3>
                <ul class="inclus-list">
                    <li>Vol aller-retour depuis le Maroc</li>
                    <li>Hébergement hôtel 4★</li>
                    <li>Transferts aéroport ↔ hôtel ↔ stade</li>
                    <li>Billet(s) de match officiel(s)</li>
                    <li>Assistance Olé Voyages sur place</li>
                    <li>Encadrement groupe en français</li>
                </ul>
            </div>
            <div class="inclus-card no fade-in">
                <h3>❌ Non inclus</h3>
                <ul class="inclus-list">
                    <li>Visa USA (démarches personnelles)</li>
                    <li>Excursions et activités optionnelles</li>
                    <li>Dépenses personnelles</li>
                    <li>Pourboires et frais accessoires</li>
                    <li>Assurance voyage (recommandée)</li>
                    <li>Repas non mentionnés au programme</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose -->
<section class="why-choose">
    <div class="container">
        <h2 class="section-title">Pourquoi Choisir Olé Voyages ?</h2>
        <div class="features-grid">
            <div class="feature fade-in">
              
                <h3>Expertise Sportive</h3>
                <p>Spécialistes des voyages pour événements sportifs internationaux</p>
            </div>
            <div class="feature fade-in">
               
                <h3>Réseau International</h3>
                <p>Partenaires certifiés aux USA et dans le monde entier</p>
            </div>
            <div class="feature fade-in">
           
                <h3>Service Personnalisé</h3>
                <p>Solutions sur mesure adaptées à chaque groupe et budget</p>
            </div>
            <div class="feature fade-in">
              
                <h3>Basés à Casablanca</h3>
                <p>Équipe marocaine expérimentée, disponible 24h/7j</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section 
<section class="contact" id="contact">
    <div class="container">
        <h2>Réservez votre Pack Coupe du Monde 2026</h2>
        <p>Contactez-nous dès maintenant pour réserver votre place – les places sont limitées !</p>

        <form class="contact-form-style">
            {{-- @csrf --}}
            <div class="row">
                <div class="form-group col-lg-6">
                    <input type="text" name="nomcomplet" class="form-control" placeholder="Votre nom complet" required>
                </div>
                <div class="form-group col-lg-6">
                    <input type="text" name="telephone" class="form-control" placeholder="Téléphone / WhatsApp" required>
                </div>
                <div class="form-group col-lg-12">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="form-group col-lg-12">
                    <select name="pack" class="form-control" style="border-radius:8px; border:1px solid rgba(255,255,255,0.3); background:rgba(255,255,255,0.12); color:rgba(255,255,255,0.85); padding:12px 16px; margin-bottom:1rem;">
                        <option value="">-- Sélectionnez votre pack --</option>
                        <option value="pack1">Pack 1 Match – New York (42 000 MAD)</option>
                        <option value="pack2">Pack 2 Matchs – New York & Boston (69 000 MAD)</option>
                        <option value="pack3">Pack 3 Matchs – NY, Boston & Atlanta (89 800 MAD)</option>
                    </select>
                </div>
                <div class="form-group col-lg-12">
                    <textarea class="form-control" name="mss" rows="5" placeholder="Votre message ou questions..." required></textarea>
                </div>
                <div class="col-lg-12">
                    <button type="submit" class="btn btn-primary btn-block">🏆 Envoyer ma demande</button>
                </div>
            </div>
        </form>

        <div class="contact-details">
            <div class="contact-item">
                📞 <a href="tel:+212661924816">0661 924 816</a>
            </div>
            <div class="contact-item">
                🌐 <a href="https://www.olevoyages.ma" target="_blank">www.olevoyages.ma</a>
            </div>
            <div class="contact-item">
                📧 <a href="mailto:contact@olevoyages.ma">contact@olevoyages.ma</a>
            </div>
        </div>
    </div>
</section>
-->
<script>
    // Fade in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in').forEach(el => {
        observer.observe(el);
    });
</script>

@include('html.footer',['categories'=>App\Categorie::all()])
@endsection