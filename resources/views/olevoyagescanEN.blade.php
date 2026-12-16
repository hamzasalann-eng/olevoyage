@extends('html.html')
@section('content')

@include('html.header',['nom'=>"Morocco DMC - CAN 2025",'urlnom'=>'Can 2025','pays'=>App\Pays::all()])

 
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

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #d35400;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #d35400;
        }

        /* Hero Section */
        .hero {
                  color: white;
            padding: 8rem 0 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(211, 84, 0, 0.2), rgba(231, 76, 60, 0.2));
            animation: shimmer 3s ease-in-out infinite alternate;
        }

        @keyframes shimmer {
            0% { opacity: 0.2; }
            100% { opacity: 0.4; }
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

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .cta-button {
            display: inline-block;
            background: #ff5941;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(211, 84, 0, 0.3);
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(211, 84, 0, 0.4);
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

        /* AFCON 2025 Section */
        .afcon-section {
            background: white;
            padding: 5rem 0;
            position: relative;
        }

        .afcon-section::before {
            content: '⚽';
            position: absolute;
            top: 20px;
            right: 50px;
            font-size: 4rem;
            opacity: 0.1;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #27398f;
            margin-bottom: 3rem;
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

        .afcon-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 4rem;
        }

        .afcon-image {
            background: linear-gradient(45deg, #c0392b, #e74c3c);
            height: 300px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            color: white;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .afcon-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }

        .afcon-text h3 {
            color: #27398f;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .client-types {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 3rem 0;
            border-radius: 15px;
            margin: 3rem 0;
        }

        .client-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        .client-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        /* Services Grid */
        .services {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 5rem 0;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #ff5941;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .service-card:hover::before {
            transform: translateX(0);
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .service-card h3 {
            color: #27398f;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .service-card ul {
            list-style: none;
            color: #555;
        }

        .service-card li {
            padding: 0.3rem 0;
            position: relative;
            padding-left: 1.5rem;
        }

        .service-card li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #27ae60;
            font-weight: bold;
        }

        /* Why Choose Us */
        .why-choose {
            background: white;
            padding: 5rem 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        /* Contact Section */
        .contact {
            background: background: linear-gradient(135deg, #27398f 0%, #3F51B5 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;

        }

        .contact h2 {
            margin-bottom: 2rem;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .afcon-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .nav-links {
                display: none;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 1rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .client-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Scroll animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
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
        }

        .lang-btn.active {
            background: #ff5941;
            color: white;
            box-shadow: 0 2px 8px rgba(211, 84, 0, 0.3);
        }

        .lang-btn:hover {
            background: rgba(211, 84, 0, 0.1);
        }

        /* Hide/Show Language Content */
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
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        
        .carousel-caption-custom p {
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
        }
        
        .btn-custom {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            padding: 12px 25px;
            font-weight: bold;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .carousel-caption-custom {
                 left: 50%;
            }
            
           
        }
        
        .slider-pc {
            height: 500px;
            object-fit: cover;
        }
 
    </style>
</head>
<body>
    <div class="lang-switcher">
        <a href="/MoroccoCan2025" class="lang-btn " data-lang="fr">🇫🇷 FR</a>
        <a  href="/MoroccoCan2025En" class="lang-btn active" data-lang="en">🇬🇧 EN</a>
    </div>

 
    <section>
        <div id="Slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100 slider-pc" alt="CAN 2025" loading="lazy" 
                         src="assets/images/brand/can2025V.png" data-holder-rendered="true">
                    
                    <!-- Message superposé -->
                    <div class="carousel-caption-custom">
                        <h2>Welcome to AFCON 2025</h2>
                        <p>Experience Africa’s most prestigious sporting event</p>
 
 			 <a href="#afcon2025" class="cta-button">Discover more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="afcon-section" id="afcon2025">
        <div class="container">
            <h2 class="section-title">AFCON 2025 in Morocco</h2>
      
                 
                <div class="afcon-text">
                    <h3>Your Official Partner for AFCON 2025</h3>
                    <p>For the Africa Cup of Nations 2025 in Morocco, Olé Voyages partners with international travel agencies, tour operators, corporate clients, sponsors, federations, media companies, and supporters' groups.</p>
                    <p>We perfectly combine the football experience with Morocco's cultural discovery, providing smooth, safe, and professional logistics for all our partners.</p>
                </div>
       

            <div class="client-types">
                <div class="container">
                    <h3 style="text-align: center; color: #27398f; margin-bottom: 2rem;">We Work With</h3>
                    <div class="client-grid">
                        <div class="client-card fade-in">
                        
                            <h4>Travel Agencies & Tour Operators</h4>
                            <p>International partners seeking reliable local expertise</p>
                        </div>
                        <div class="client-card fade-in">
                           
                            <h4>Corporate Clients</h4>
                            <p>Sponsors, federations, media companies and businesses</p>
                        </div>
                        <div class="client-card fade-in">
                          
                            <h4>Supporters' Groups</h4>
                            <p>Football fans combining sport with cultural discovery</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">Our AFCON 2025 Services</h2>
            <div class="services-grid">
                <div class="service-card fade-in">
                
                    <h3>Transport & Transfers</h3>
                    <ul>
                        <li>Airport - hotel - stadium transfers</li>
                        <li>Private cars, minibuses, coaches</li>
                        <li>Professional drivers</li>
                        <li>Luxury transport options</li>
                    </ul>
                </div>

                <div class="service-card fade-in">
                     
                    <h3>Accommodations</h3>
                    <ul>
                        <li>Hotel bookings at all categories</li>
                        <li>Authentic riads experiences</li>
                        <li>Group accommodations</li>
                        <li>Budget-friendly to luxury options</li>
                    </ul>
                </div>

                <div class="service-card fade-in">
                
                    <h3>Tours & Excursions</h3>
                    <ul>
                        <li>Marrakech, Fes, Rabat, Casablanca</li>
                        <li>Chefchaouen blue city</li>
                        <li>Sahara desert adventures</li>
                        <li>Cultural discoveries</li>
                    </ul>
                </div>

                <div class="service-card fade-in">
                   
                    <h3>Corporate Events</h3>
                    <ul>
                        <li>Seminar organization</li>
                        <li>Custom team building</li>
                        <li>Incentive trips</li>
                        <li>Event logistics</li>
                    </ul>
                </div>

                <div class="service-card fade-in">
                  
                    <h3>VIP Services</h3>
                    <ul>
                        <li>VIP hospitality for delegations</li>
                        <li>Premium high-end services</li>
                        <li>Personal assistance</li>
                        <li>Official protocol support</li>
                    </ul>
                </div>

                <div class="service-card fade-in">
                     
                    <h3>Multilingual Support</h3>
                    <ul>
                        <li>English-speaking team</li>
                        <li>French and Spanish support</li>
                        <li>Arabic assistance</li>
                        <li>24/7 service availability</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="why-choose">
        <div class="container">
            <h2 class="section-title">Why Choose Olé Voyages?</h2>
            <div class="features-grid">
                <div class="feature fade-in">
            
                    <h3>Proven Expertise</h3>
                    <p>Specialists in receptive tourism, sports events, and group travel in Morocco</p>
                </div>

                <div class="feature fade-in">
                    
                    <h3>Strong Network</h3>
                    <p>Nationwide network of hotels, transport companies, and certified providers</p>
                </div>

                <div class="feature fade-in">
                    
                    <h3>Flexibility & Professionalism</h3>
                    <p>Tailored solutions adapted to every partner's specific needs</p>
                </div>

                <div class="feature fade-in">
                    
                    <h3>Based in Casablanca</h3>
                    <p>Local experienced team at the heart of Morocco's economic center</p>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="container">
            <h2>Contact Olé Voyages</h2>
            <p>Your trusted partner for a successful AFCON 2025 in Morocco</p>
            <div class="contact-info">
               <form  class="contact-form-style"   >
                             <!-- @csrf -->

										<div class="row">

										<div class="form-group col-lg-6">
											<input type="text" name="nomcomplet" class="form-control" id="name1" placeholder="Your name" required>
										</div>
										<div class="form-group col-lg-6">
											<input type="text"  name="telephone" class="form-control" id="name2" placeholder="Phone" required>
										</div>
										<div class="form-group col-lg-12">
											<input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
										</div>

										<div class="form-group col-lg-12">
											<textarea class="form-control" name="mss" name="example-textarea-input" rows="6" placeholder="Message" required></textarea>
										</div>
										<button type="submit" class="btn btn-primary btn-block" style="background-color: #ff5941 !important">Send  message</button>
                    </div>

            </div>
        </div>
    </section>

  

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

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

        // Add dynamic background animation
        function createFloatingElements() {
            const hero = document.querySelector('.hero');
            for (let i = 0; i < 5; i++) {
                const element = document.createElement('div');
                element.style.cssText = `
                    position: absolute;
                    width: 20px;
                    height: 20px;
                    background: rgba(255, 255, 255, 0.1);
                    border-radius: 50%;
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    animation: float ${3 + Math.random() * 4}s ease-in-out infinite;
                    pointer-events: none;
                `;
                hero.appendChild(element);
            }
        }

        createFloatingElements();
    </script>


@include('html.footer',['categories'=>App\Categorie::all()])
@endsection