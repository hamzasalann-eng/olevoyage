<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ole Voyages - Confirmation de Réservation</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .email-container {
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideIn 0.8s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        .logo {
            position: relative;
            z-index: 2;
            font-size: 1.5em;
            font-weight: bold;
            color: white;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .tagline {
            position: relative;
            z-index: 2;
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1em;
            font-weight: 300;
        }
        
        .content {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 1.3em;
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: 600;
        }
        
        .status-card {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 25px 0;
            border-left: 5px solid #f39c12;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateX(0);
            transition: transform 0.3s ease;
        }
        
        .status-card:hover {
            transform: translateX(5px);
        }
        
        .status-title {
            font-size: 1.1em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .status-icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
            background: #f39c12;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .trip-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin: 25px 0;
            border: 1px solid #e9ecef;
        }
        
        .trip-info h3 {
            color: #f39c12;
            margin-bottom: 15px;
            font-size: 1.2em;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #2c3e50;
            font-weight: bold;
        }
        
        .warning-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffc107;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            position: relative;
        }
        
        .warning-box::before {
            content: '⚠️';
            position: absolute;
            top: -10px;
            left: 20px;
            background: #ffc107;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 16px;
        }
        
        .warning-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 10px;
            margin-left: 30px;
        }
        
        .payment-section {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 25px 0;
        }
        
        .payment-title {
            color: #1976d2;
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .payment-method {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }
        
        .payment-method:hover {
            transform: translateY(-2px);
        }
        
        .method-title {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .required-info {
            background: #f1f8e9;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            border-left: 4px solid #4caf50;
        }
        
        .required-info h4 {
            color: #2e7d32;
            margin-bottom: 15px;
        }
        
        .info-list {
            list-style: none;
            padding: 0;
        }
        
        .info-list li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(46, 125, 50, 0.1);
            color: #2c3e50;
        }
        
        .info-list li:last-child {
            border-bottom: none;
        }
        
        .contact-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
        }
        
        .contact-title {
            font-size: 1.2em;
            margin-bottom: 15px;
        }
        
        .contact-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 15px 0;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .footer {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .footer-content {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .address {
            font-size: 1.1em;
            margin-bottom: 15px;
            font-weight: 500;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }
        
        .social-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .reservation-status {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4caf50;
            color: white;
            padding: 15px 25px;
             
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            animation: pulse 2s infinite;
        }
.logo {
            margin-bottom: 15px;
		text-align: center !importante;

        }
        
        .logo img {
            max-height: 60px;
            width: auto;
text-align: center !importante;

        }
        
        @keyframes pulse {
            0% { box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3); }
            50% { box-shadow: 0 4px 25px rgba(76, 175, 80, 0.6); }
            100% { box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3); }
        }
        
        @media (max-width: 768px) {
            .email-container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .header, .content, .footer {
                padding: 20px 15px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .contact-info {
                flex-direction: column;
                align-items: center;
            }
            
            .reservation-status {
                position: static;
                margin: 10px;
                text-align: center;
            }
 .logo {
            margin-bottom: 15px;
		text-align: center !importante;
margin-left: 408%;
        }
        
        .logo img {
            max-height: 60px;
            width: auto;
text-align: center !importante;
margin-left: 408%;
        }
        }
    </style>
</head>
<body>
    <div class="reservation-status">
        Statut: {{$reservation->statut}}
    </div>
    
    <div class="email-container">
        <header class="header">
<div class="logo">
                <img style="text-align: center;" src="https://www.olevoyages.ma/assets/images/logoV.png" alt="OLÉ VOYAGES Logo">
            </div>
            <h1 style="color: white;text-align: center;">OLÉ VOYAGES</h1>
            <div class="tagline">Votre Partenaire Voyage de Confiance</div>
        </header>
        
        <div class="content">
            <div class="greeting">
                Bonjour {{$reservation->name}},
            </div>
            
            <div class="status-card">
                <div class="status-title">
                    <div class="status-icon">✓</div>
                    Confirmation de Disponibilité
                </div>
                <p>Nous avons le plaisir de vous confirmer que votre voyage est disponible et que votre pré-réservation a été prise en compte avec succès.</p>
            </div>
            
            <div class="trip-info">
                <h3>📍 Détails de votre Voyage</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Destination</div>
                        <div class="info-value">{{$reservation->sejour->titre}}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Période</div>
                        <div class="info-value">Du {{$reservation->date->dateDebut}} au {{$reservation->date->dateFin}}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Montant Total</div>
                        <div class="info-value">{{$reservation->Totale}} MAD</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">{{$reservation->telephone}}</div>
                    </div>
                </div>
            </div>
            
            <div class="warning-box">
                <div class="warning-title">Important - Délai de Paiement</div>
                <p>Pour finaliser votre réservation, un acompte de <strong>50%</strong> doit être versé dans les <strong>24 heures</strong> suivant ce message. Passé ce délai, votre réservation ne sera plus garantie.</p>
            </div>
            
            <div class="payment-section">
                <div class="payment-title">💳 Modes de Paiement Disponibles</div>
                
                <div class="payment-method">
                    <div class="method-title">🏢 Paiement en Agence</div>
                    <p>En espèces, directement à notre agence :<br>
                    <strong>30, Rue BnouZarara – Maarif, Casablanca</strong></p>
                </div>
                
                <div class="payment-method">
                    <div class="method-title">🏦 Versement Bancaire</div>
                    <p>Dans n'importe quelle agence de la <strong>Banque Populaire</strong><br>
                    <strong>RIB :</strong> 190.780.212.111.335.691.000.107<br>
                    <strong>Titulaire :</strong> Ole Voyages</p>
                </div>
            </div>
            
            <div class="required-info">
                <h4>📋 Informations à Fournir Après Paiement</h4>
                <ul class="info-list">
                    <li><strong>• Noms & Prénoms :</strong> {{$reservation->name}}</li>
                    <li><strong>• Téléphone :</strong> {{$reservation->telephone}}</li>
                                       <li><strong>• Bordereau de versement :</strong> Photo ou scan du reçu</li>
                </ul>
            </div>
            
            <div class="contact-section">
                <div class="contact-title">📞 Nous Contacter</div>
                <div class="contact-info">
                    <div class="contact-item">📱 0522 236 465</div>
                    <div class="contact-item">📱 0661 683 641</div>
                    <div class="contact-item">📱 0661 577 450</div>
                    
                </div>
                <div class="contact-info">
                    <div class="contact-item">📧 contact@olevoyages.ma</div>
                </div>
            </div>
            
            <p style="text-align: center; margin-top: 30px; color: #666; font-style: italic;">
                Merci pour votre confiance. Préparez-vous à vivre un séjour inoubliable alliant détente et aventure !
            </p>
            
            <p style="text-align: center; margin-top: 20px; font-weight: bold; color: #2c3e50;">
                Très cordialement,<br>
                L'équipe Olé Voyages
            </p>
        </div>
        
        <footer class="footer">
            <div class="footer-content">
                <div class="address">
                    30 Rue Bnou Zarara Maarif, Casablanca<br>
                    Tél: +212 0522 236 465 / +212 0661 683 641
                </div>
                <div class="social-links">
                    <a href="http://www.olevoyages.ma">🌐 Site Web</a>
                    <a href="http://www.facebook.com/Olevoyages.ma">📘 Facebook</a>
                    <a href="mailto:contact@olevoyages.ma">📧 Email</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>