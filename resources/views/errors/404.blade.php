!<!DOCTYPE html>
<html lang="en">
<head>
   	<!-- META DATA -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="description" content="Agence de voyages Casablanca : Séjours à petits prix - Olé Voyages">
        <meta property="og:type" content="article"/>
        <meta property="og:url" content="olevoyages.ma"/>
			   <!-- facebook pixel -->
		<meta name="facebook-domain-verification" content="hjmwheyhwbi2l0e1gehsetyjkghtvh" />

		<meta name="author" content="Agence de voyages Casablanca">
		<meta name="keywords" content="Agence de voyages Casablanca : Séjours à petits prix - Olé Voyages">
        <link rel="icon" href="favicon.ico" type="image/x-icon">
        <link rel="shortcut icon" type="image/x-icon" href="/assets/images/brand/logoolenew.jpeg">
        
		<!-- Title -->
		<title>Agence de voyages Casablanca</title>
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
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .clouds {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .cloud {
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 100px;
            animation: float 20s infinite ease-in-out;
        }

        .cloud:before, .cloud:after {
            content: '';
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 100px;
        }

        .cloud1 {
            width: 100px;
            height: 40px;
            top: 20%;
            left: -100px;
            animation-delay: 0s;
        }

        .cloud2 {
            width: 150px;
            height: 50px;
            top: 50%;
            left: -150px;
            animation-delay: 5s;
        }

        .cloud3 {
            width: 120px;
            height: 45px;
            top: 70%;
            left: -120px;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateX(0) translateY(0);
            }
            25% {
                transform: translateX(30vw) translateY(-20px);
            }
            50% {
                transform: translateX(60vw) translateY(10px);
            }
            75% {
                transform: translateX(90vw) translateY(-15px);
            }
            100% {
                transform: translateX(120vw) translateY(0);
            }
        }

        .container {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 40px;
            max-width: 700px;
        }

        .plane {
            font-size: 100px;
            animation: fly 3s ease-in-out infinite;
            display: inline-block;
            margin-bottom: 20px;
        }

        @keyframes fly {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            25% {
                transform: translateY(-20px) rotate(-5deg);
            }
            75% {
                transform: translateY(20px) rotate(5deg);
            }
        }

        h1 {
            font-size: 120px;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.3);
            letter-spacing: 5px;
        }

        h2 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 300;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 40px;
            font-size: 16px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        .compass {
            position: absolute;
            bottom: 40px;
            right: 40px;
            width: 80px;
            height: 80px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 80px;
            }
            h2 {
                font-size: 24px;
            }
            p {
                font-size: 16px;
            }
            .plane {
                font-size: 70px;
            }
            .compass {
                width: 60px;
                height: 60px;
                font-size: 30px;
                bottom: 20px;
                right: 20px;
            }
            .buttons {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="clouds">
        <div class="cloud cloud1"></div>
        <div class="cloud cloud2"></div>
        <div class="cloud cloud3"></div>
    </div>

    <div class="container">
        <div class="plane">✈️</div>
        <h1>404</h1>
        <h2>Perdu en chemin ?</h2>
        <p>Oups ! Il semble que cette destination n’existe pas.
Ne vous inquiétez pas — chaque grande aventure comporte quelques détours.
Remettons-vous sur la bonne voie !</p>
        
        <div class="buttons">
            <a href="/" class="btn btn-primary">
                🏠 Retour à l'accueil
            </a>
            
        </div>
    </div>

    <div class="compass">🧭</div>
</body>
</html>