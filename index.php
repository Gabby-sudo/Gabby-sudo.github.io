<?php
// Simple landing page that leads to login or register
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - Varsity Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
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
            overflow-x: hidden;
        }

        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            opacity: 0.3;
        }

        .landing-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Hero Section */
        .hero-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
        }

        .hero-content {
            max-width: 500px;
            animation: slideInDown 0.8s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            margin-bottom: 25px;
        }

        .logo-container img {
            width: 80px;
            height: 80px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .hero-title {
            font-size: 2.5em;
            color: white;
            margin-bottom: 10px;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: 1.1em;
            color: #e0e7ff;
            margin-bottom: 30px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .hero-description {
            color: #d1d5db;
            font-size: 1em;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 30px;
        }

        .btn-primary {
            padding: 14px 30px;
            background: white;
            color: #667eea;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary {
            padding: 14px 30px;
            background: transparent;
            color: white;
            border: 2px solid white;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }

        /* Features Section */
        .features-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 20px;
            margin: 0 20px 30px 20px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .features-title {
            color: #2563eb;
            font-size: 1.8em;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .feature-card {
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #2563eb;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
        }

        .feature-icon {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .feature-title {
            color: #2563eb;
            font-size: 1.1em;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-description {
            color: #4b5563;
            font-size: 0.95em;
            line-height: 1.6;
        }

        /* Footer */
        .footer-section {
            text-align: center;
            padding: 20px;
            color: white;
            font-size: 0.9em;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2em;
            }

            .hero-subtitle {
                font-size: 1em;
            }

            .features-section {
                margin: 0 15px 25px 15px;
                padding: 30px 15px;
            }

            .features-grid {
                gap: 15px;
            }

            .feature-card {
                padding: 18px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 0;
            }

            .landing-wrapper {
                min-height: auto;
            }

            .hero-section {
                padding: 30px 15px 40px 15px;
                min-height: auto;
            }

            .hero-content {
                max-width: 100%;
            }

            .logo-container img {
                width: 70px;
                height: 70px;
            }

            .hero-title {
                font-size: 1.7em;
                margin-bottom: 8px;
            }

            .hero-subtitle {
                font-size: 0.95em;
                margin-bottom: 20px;
            }

            .hero-description {
                font-size: 0.9em;
                margin-bottom: 30px;
                line-height: 1.5;
            }

            .btn-group {
                gap: 10px;
                margin-bottom: 25px;
            }

            .btn-primary, .btn-secondary {
                padding: 12px 24px;
                font-size: 0.95em;
                width: 100%;
            }

            .features-section {
                margin: 0 12px 20px 12px;
                padding: 20px 15px;
                border-radius: 15px;
            }

            .features-title {
                font-size: 1.4em;
                margin-bottom: 20px;
            }

            .features-grid {
                gap: 12px;
            }

            .feature-card {
                padding: 15px;
                border-radius: 10px;
            }

            .feature-icon {
                font-size: 2em;
                margin-bottom: 8px;
            }

            .feature-title {
                font-size: 1em;
                margin-bottom: 6px;
            }

            .feature-description {
                font-size: 0.85em;
            }

            .footer-section {
                padding: 15px;
                font-size: 0.8em;
            }
        }

        @media (max-width: 320px) {
            .hero-title {
                font-size: 1.5em;
            }

            .hero-subtitle {
                font-size: 0.85em;
            }

            .logo-container img {
                width: 60px;
                height: 60px;
            }
        }

        /* Desktop Features Grid */
        @media (min-width: 769px) {
            .features-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>
<body>
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="jojo.mp4" type="video/mp4">
    </video>

    <div class="landing-wrapper">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="logo-container">
                    <img src="Logo%20expense.jpg" alt="Expense Logo"/>
                </div>
                
                <h1 class="hero-title">Varsity Expense Tracker</h1>
                <p class="hero-subtitle">THE TRACKER YOU CAN TRUST!!!.</p>
                <p class="hero-description">
                    Take control of your spending. Track expenses, manage your budget, and make smarter financial decisions as a student.
                </p>

                <div class="btn-group">
                    <button class="btn-primary" onclick="window.location.href='login.php?force=1'">Login to Your Account</button>
                    <button class="btn-secondary" onclick="window.location.href='register.php?force=1'">Create New Account</button>
                </div>

                <p style="color: #d1d5db; font-size: 0.85em;">
                    ✓ Secure · ✓ Simple · ✓ Student-focused
                </p>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <h2 class="features-title">Why Choose Varsity Tracker?</h2>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <div class="feature-title">Smart Budgeting</div>
                    <div class="feature-description">Set monthly budgets and monitor your spending in real-time with instant alerts.</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <div class="feature-title">Category Tracking</div>
                    <div class="feature-description">Organize expenses by category (Food, Transport, Books, Entertainment, etc.).</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <div class="feature-title">Mobile Friendly</div>
                    <div class="feature-description">Access your expenses anywhere, anytime with our fully responsive design.</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <div class="feature-title">Secure & Private</div>
                    <div class="feature-description">Your financial data is encrypted and protected with industry-standard security.</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <div class="feature-title">Quick Logging</div>
                    <div class="feature-description">Add expenses in seconds with our intuitive and simple interface.</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <div class="feature-title">Visual Insights</div>
                    <div class="feature-description">See your spending patterns with progress bars and clear visual representations.</div>
                </div>
            </div>
        </section>

        <!-- Footer Section -->
        <section class="footer-section">
            <p>© 2025 Varsity Expenses Tracker | Level 300 IT Project</p>
            <p>A TRACKER YOU CAN TRUST!!!.</p>
        </section>
    </div>

    <script src="main.js"></script>
</body>
</html>
