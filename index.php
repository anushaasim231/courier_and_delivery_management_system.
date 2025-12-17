<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FastTrack Courier - Professional Delivery Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            padding: 20px 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        }

        .navbar.scrolled {
            padding: 15px 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .navbar-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #FF6B35 0%, #E85A2A 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 12px;
        }


        .navbar-nav {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .navbar-link {
            color: #1A1F36;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            position: relative;
        }

        .navbar-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #FF6B35 0%, #E85A2A 100%);
            transition: width 0.3s;
        }

        .navbar-link:hover::after {
            width: 100%;
        }

        .navbar-link:hover {
            color: #FF6B35;
        }

        .navbar-cta {
            background: linear-gradient(135deg, #FF6B35 0%, #E85A2A 100%);
            color: white;
            padding: 12px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
        }

        .navbar-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(255, 107, 53, 0.4);
        }

        .hero-section {
            background: linear-gradient(135deg, #004E89 0%, #003D6B 50%, #1A1F36 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.1) 0%, transparent 70%);
            top: 50%;
            right: -100px;
            transform: translateY(-50%) rotate(-15deg);
            animation: heroFloat 20s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.15) 0%, transparent 70%);
            top: -200px;
            left: -200px;
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes heroFloat {
            0%, 100% { transform: translateY(-50%) rotate(-15deg); }
            50% { transform: translateY(-45%) rotate(-10deg); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.2); opacity: 0.25; }
        }

        .hero-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 40px;
            color: white;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: clamp(48px, 7vw, 72px);
            font-weight: 900;
            margin-bottom: 24px;
            line-height: 1.1;
            letter-spacing: -2px;
            animation: slideInUp 1s ease;
        }

        .hero-title span {
            background: linear-gradient(135deg, #FF6B35 0%, #FFB300 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: clamp(18px, 3vw, 24px);
            font-weight: 400;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 700px;
            line-height: 1.6;
            animation: slideInUp 1s ease 0.2s both;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            animation: slideInUp 1s ease 0.4s both;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-hero {
            padding: 18px 40px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 17px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn-primary-hero {
            background: linear-gradient(135deg, #FF6B35 0%, #E85A2A 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.4);
        }

        .btn-primary-hero:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 40px rgba(255, 107, 53, 0.5);
        }

        .btn-secondary-hero {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .btn-secondary-hero:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .features-section {
            padding: 120px 40px;
            background: #F5F7FA;
        }

        .features-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: clamp(36px, 5vw, 48px);
            font-weight: 900;
            color: #1A1F36;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 20px;
            color: #4A5568;
            margin-bottom: 80px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }

        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
            border-color: #FF6B35;
        }

        .feature-icon {
            font-size: 56px;
            margin-bottom: 24px;
            display: inline-block;
            filter: drop-shadow(0 4px 8px rgba(255, 107, 53, 0.2));
        }

        .feature-title {
            font-size: 24px;
            font-weight: 800;
            color: #1A1F36;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .feature-description {
            color: #4A5568;
            line-height: 1.7;
            font-size: 16px;
        }

        .stats-section {
            background: linear-gradient(135deg, #d8d1ceff 0%, #E85A2A 100%);
            padding: 80px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .stats-container {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 60px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .stat-number {
            font-size: 56px;
            font-weight: 900;
            margin-bottom: 12px;
            letter-spacing: -2px;
        }

        .stat-label {
            font-size: 18px;
            opacity: 0.95;
            font-weight: 600;
        }

        .cta-section {
            padding: 120px 40px;
            background: white;
            text-align: center;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-title {
            font-size: clamp(36px, 5vw, 48px);
            font-weight: 900;
            color: #1A1F36;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .cta-subtitle {
            font-size: 20px;
            color: #4A5568;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .footer {
            background: linear-gradient(135deg, #1A1F36 0%, #0F1419 100%);
            color: white;
            padding: 60px 40px 30px;
        }

        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
        }

        .footer-title {
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #FF6B35 0%, #FFB300 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
        }

        .footer-link:hover {
            color: #FF6B35;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #1A1F36;
        }

        @media (max-width: 768px) {
            .navbar-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .navbar-nav.active {
                display: flex;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-hero {
                width: 100%;
                justify-content: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 40px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar" id="navbar">
        <div class="navbar-container">
            <a href="#" class="navbar-brand">FastTrack</a>
            <button class="mobile-menu-toggle" onclick="toggleMenu()">Menu</button>
            <div class="navbar-nav" id="navMenu">
                <a href="#features" class="navbar-link">Features</a>
                <a href="#about" class="navbar-link">About</a>
                <a href="login.php" class="navbar-link">Login</a>
                <a href="register.php" class="navbar-cta">Get Started</a>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">
                Deliver Faster with<br><span>FastTrack Courier</span>
            </h1>
            <p class="hero-subtitle">
                Revolutionary delivery management system powered by cutting-edge technology. Track, manage, and optimize your courier operations with real-time insights and seamless logistics solutions.
            </p>
            <div class="hero-buttons">
                <a href="login.php" class="btn-hero btn-primary-hero">
                    Access Dashboard
                </a>
                <a href="register.php" class="btn-hero btn-secondary-hero">
                    Create Account
                </a>
            </div>
        </div>
    </section>

    <section id="features" class="features-section">
        <div class="features-container">
            <h2 class="section-title">Why Choose FastTrack?</h2>
            <p class="section-subtitle">
                The most advanced courier management platform built for modern logistics
            </p>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">*</div>
                    <h3 class="feature-title">Lightning Fast Delivery</h3>
                    <p class="feature-description">
                        Experience blazing-fast delivery times with our AI-powered routing algorithms and dedicated fleet management system.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">*</div>
                    <h3 class="feature-title">Secure & Reliable</h3>
                    <p class="feature-description">
                        Enterprise-grade security with end-to-end encryption, real-time tracking, and comprehensive insurance coverage.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">*</div>
                    <h3 class="feature-title">Advanced Analytics</h3>
                    <p class="feature-description">
                        Powerful dashboard with detailed analytics, performance metrics, and actionable business intelligence insights.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">*</div>
                    <h3 class="feature-title">Multi-User System</h3>
                    <p class="feature-description">
                        Dedicated portals for customers, staff, and administrators with role-based access control and permissions.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">*</div>
                    <h3 class="feature-title">Mobile Optimized</h3>
                    <p class="feature-description">
                        Fully responsive design that works flawlessly on all devices - desktop, tablet, and mobile platforms.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">*</div>
                    <h3 class="feature-title">24/7 Support</h3>
                    <p class="feature-description">
                        Round-the-clock customer support with multiple channels including live chat, email, and phone assistance.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Packages Delivered</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">2K+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100+</div>
                <div class="stat-label">Delivery Points</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Service Available</div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Transform Your Delivery Operations?</h2>
            <p class="cta-subtitle">
                Join thousands of satisfied customers who trust FastTrack Courier for their delivery needs. Start shipping smarter today.
            </p>
            <div class="hero-buttons" style="justify-content: center;">
                <a href="register.php" class="btn-hero btn-primary-hero">
                    Start Free Trial
                </a>
                <a href="login.php" class="btn-hero btn-secondary-hero" style="border: 2px solid #FF6B35; color: #FF6B35;">
                    Sign In
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <h3 class="footer-title">FastTrack Courier</h3>
            <p style="text-align: center; color: rgba(255, 255, 255, 0.7); margin-bottom: 20px;">
                Delivering excellence, one package at a time.
            </p>
            <div class="footer-links">
                <a href="#features" class="footer-link">Features</a>
                <a href="#about" class="footer-link">About Us</a>
                <a href="login.php" class="footer-link">Login</a>
                <a href="register.php" class="footer-link">Register</a>
                <a href="#" class="footer-link">Contact</a>
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 FastTrack Courier. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('active');
        }
    </script>
</body>
</html>