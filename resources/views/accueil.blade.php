<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Médicale Pro - Accueil</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #3584df 0%, #0d61cf 100%);
            min-height: 100vh;
        }

        /* Header et Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1639ff;
            text-decoration: none;
        }

        .logo i {
            margin-right: 10px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #5832ff;
        }

        .btn-login {
            background: #0d0aca;
            color: white !important;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            transition: transform 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: #3243e4;
        }

        /* Hero Section */
        .hero {
            margin-top: 80px;
            padding: 4rem 2rem;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease;
        }

        .btn-hero {
            background: white;
            color: #667eea;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: transform 0.3s;
            animation: fadeInUp 1.2s ease;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Stats Section */
        .stats {
            max-width: 1200px;
            margin: -50px auto 0;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 3rem;
            color: #4865e9;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }

        /* Features Section */
        .features {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .section-title {
            text-align: center;
            font-size: 2rem;
            color: white;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-item {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        .feature-item i {
            font-size: 2.5rem;
            color: #3655db;
            margin-bottom: 1rem;
        }

        .feature-item h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        .feature-item p {
            color: #666;
            line-height: 1.6;
        }

        /* Recent Patients Table */
        .recent-patients {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .recent-patients h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            color: #333;
            font-weight: bold;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .badge {
            background: #4CAF50;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        /* Call to Action */
        .cta {
            background: linear-gradient(135deg, #4264ff 0%, #3b38ff 100%);
            padding: 4rem 2rem;
            text-align: center;
            color: white;
            margin-top: 4rem;
        }

        .cta h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta-buttons {
            margin-top: 2rem;
        }

        .btn-cta {
            background: white;
            color: #667eea;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            margin: 0 0.5rem;
            display: inline-block;
            transition: transform 0.3s;
        }

        .btn-cta-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            margin: 0 0.5rem;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-cta-outline:hover {
            background: white;
            color: #667eea;
        }

        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h4 {
            margin-bottom: 1rem;
        }

        .footer-section p {
            opacity: 0.8;
            line-height: 1.6;
        }

        .social-links a {
            color: white;
            margin-right: 1rem;
            font-size: 1.2rem;
            transition: opacity 0.3s;
        }

        .social-links a:hover {
            opacity: 0.7;
        }

        .copyright {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.7;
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

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .stats {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo">
                <i class="fas fa-hospital-user"></i>
                MediGest Pro
            </a>
            <div class="nav-links">
                <a href="#accueil">Accueil</a>
                <a href="#features">Fonctionnalités</a>
                <a href="#contact">Contact</a>
                @if(Route::has('login'))
                    @auth
                        <a href="{{ route('patients.index') }}" class="btn-login">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-login">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="accueil">
        <h1>Gestion Médicale Simplifiée</h1>
        <p>Gérez vos patients efficacement avec notre plateforme moderne et intuitive</p>
        @guest
            <a href="{{ route('login') }}" class="btn-hero">
                <i class="fas fa-rocket"></i> Commencer maintenant
            </a>
        @else
            <a href="{{ route('patients.index') }}" class="btn-hero">
                <i class="fas fa-tachometer-alt"></i> Accéder au Dashboard
            </a>
        @endguest
    </section>

    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-card">
            <i class="fas fa-users"></i>
            <div class="stat-number">{{ $totalPatients ?? 0 }}</div>
            <div class="stat-label">Patients enregistrés</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-user-md"></i>
            <div class="stat-number">{{ $totalUsers ?? 0 }}</div>
            <div class="stat-label">Professionnels de santé</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-calendar-check"></i>
            <div class="stat-number">24/7</div>
            <div class="stat-label">Disponibilité</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-chart-line"></i>
            <div class="stat-number">100%</div>
            <div class="stat-label">Satisfaction client</div>
        </div>
    </div>

    <!-- Fonctionnalités -->
    <div class="features" id="features">
        <h2 class="section-title">Fonctionnalités Principales</h2>
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-address-card"></i>
                <h3>Gestion des Patients</h3>
                <p>Ajoutez, modifiez et suivez facilement tous vos patients avec une interface intuitive.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-file-pdf"></i>
                <h3>Export PDF</h3>
                <p>Générez des rapports PDF professionnels de vos listes de patients en un clic.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-search"></i>
                <h3>Recherche Avancée</h3>
                <p>Trouvez rapidement vos patients grâce à notre système de recherche puissant.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-chart-bar"></i>
                <h3>Statistiques</h3>
                <p>Visualisez vos données avec des graphiques et statistiques détaillés.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-lock"></i>
                <h3>Sécurité Maximale</h3>
                <p>Vos données sont protégées avec les meilleurs standards de sécurité.</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-mobile-alt"></i>
                <h3>Responsive Design</h3>
                <p>Accédez à votre espace depuis n'importe quel appareil (mobile, tablette, PC).</p>
            </div>
        </div>
    </div>

    <!-- Derniers patients -->
    @if(isset($recentPatients) && count($recentPatients) > 0)
    <div class="recent-patients">
        <h3><i class="fas fa-history"></i> Derniers Patients Ajoutés</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Date d'inscription</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentPatients as $patient)
                <tr>
                    <td>{{ $patient->id }}</td>
                    <td>{{ $patient->user->name ?? 'N/A' }}</td>
                    <td>{{ $patient->user->email ?? 'N/A' }}</td>
                    <td>{{ $patient->created_at->format('d/m/Y') }}</td>
                    <td><span class="badge">Actif</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Call to Action -->
    <div class="cta">
        <h2>Prêt à révolutionner votre gestion médicale ?</h2>
        <p>Rejoignez des milliers de professionnels qui nous font confiance</p>
        <div class="cta-buttons">
            @guest
                <a href="{{ route('register') }}" class="btn-cta">
                    <i class="fas fa-user-plus"></i> Créer un compte
                </a>
                <a href="{{ route('login') }}" class="btn-cta-outline">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </a>
            @else
                <a href="{{ route('patients.index') }}" class="btn-cta">
                    <i class="fas fa-tachometer-alt"></i> Aller au Dashboard
                </a>
            @endguest
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h4><i class="fas fa-hospital-user"></i> MediGest Pro</h4>
                <p>Solution complète de gestion des patients pour professionnels de santé.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h4>Liens Rapides</h4>
                <p><a href="#accueil" style="color: white; text-decoration: none;">Accueil</a></p>
                <p><a href="#features" style="color: white; text-decoration: none;">Fonctionnalités</a></p>
                <p><a href="{{ route('login') }}" style="color: white; text-decoration: none;">Connexion</a></p>
                @if(Route::has('register'))
                <p><a href="{{ route('register') }}" style="color: white; text-decoration: none;">Inscription</a></p>
                @endif
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-envelope"></i> contact@medigestpro.com</p>
                <p><i class="fas fa-phone"></i> +221 77 777 77 77</p>
                <p><i class="fas fa-map-marker-alt"></i> Dakar, Sénégal</p>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2024 MediGest Pro - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>
