<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BANKERBETS - Premium Prediction Tips</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --accent: #e74c3c;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --gray: #95a5a6;
            --text: #333;
            --card-bg: #fff;
            --header-bg: #fff;
            --footer-bg: #2c3e50;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .dark-theme {
            --primary: #2980b9;
            --secondary: #27ae60;
            --accent: #c0392b;
            --dark: #ecf0f1;
            --light: #2c3e50;
            --gray: #7f8c8d;
            --text: #ecf0f1;
            --card-bg: #34495e;
            --header-bg: #2c3e50;
            --footer-bg: #1a252f;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--text);
            transition: var(--transition);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header Styles */
        header {
            background-color: var(--header-bg);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
            transition: var(--transition);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            width: 100%;
        }

        .logo {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .logo img {
            height: 40px;
            margin-right: 10px;
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Hamburger Menu */
        .hamburger-menu {
            display: none;
            flex-direction: column;
            justify-content: space-around;
            width: 30px;
            height: 25px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .hamburger-menu span {
            width: 100%;
            height: 3px;
            background-color: var(--text);
            border-radius: 5px;
            transition: var(--transition);
        }

        .hamburger-menu.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger-menu.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger-menu.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }

        nav {
            flex-grow: 1;
            display: flex;
            justify-content: center;
        }

        nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            width: 100%;
            justify-content: center;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            white-space: nowrap;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        .auth-buttons {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary);
        }

        .btn-outline {
            border: 1px solid var(--primary);
            color: var(--primary);
            background: transparent;
            margin-right: 10px;
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
        }

        /* Account dropdown */
        .account-dropdown {
            position: relative;
            display: inline-block;
        }

        .account-btn {
            background: none;
            border: none;
            color: var(--text);
            cursor: pointer;
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        .account-btn i {
            margin-right: 5px;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: var(--card-bg);
            min-width: 160px;
            box-shadow: var(--shadow);
            z-index: 1;
            border-radius: 4px;
            overflow: hidden;
        }

        .dropdown-content a {
            color: var(--text);
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: var(--transition);
        }

        .dropdown-content a:hover {
            background-color: var(--light);
        }

        .account-dropdown:hover .dropdown-content {
            display: block;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        /* Plans Section */
        .section-title {
            text-align: center;
            margin: 40px 0 30px;
            color: var(--text);
        }

        .plans {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .plan-card {
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: var(--shadow);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .plan-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .plan-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 20px;
        }

        .plan-features {
            list-style: none;
            margin-bottom: 25px;
            text-align: left;
            padding: 0;
        }

        .plan-features li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .plan-features li i {
            color: var(--secondary);
            margin-right: 10px;
        }

        /* Past Predictions */
        .predictions {
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: var(--shadow);
            padding: 30px;
            margin-bottom: 50px;
        }

        .prediction-filters {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 8px 16px;
            margin: 0 5px;
            background-color: transparent;
            border: 1px solid var(--gray);
            border-radius: 4px;
            color: var(--text);
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-btn.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .prediction-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .prediction-card {
            background-color: var(--light);
            border-radius: 8px;
            padding: 20px;
            transition: var(--transition);
        }

        .prediction-card.won {
            border-left: 4px solid var(--secondary);
        }

        .prediction-card.lost {
            border-left: 4px solid var(--accent);
        }

        .prediction-card.pending {
            border-left: 4px solid var(--primary);
        }

        .match-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .teams {
            font-weight: 500;
        }

        .league {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .prediction-text {
            margin-bottom: 15px;
            font-weight: 500;
        }

        .prediction-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .result-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-won {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--secondary);
        }

        .badge-lost {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--accent);
        }

        .badge-pending {
            background-color: rgba(52, 152, 219, 0.2);
            color: var(--primary);
        }

        /* Footer */
        footer {
            background-color: var(--footer-bg);
            color: white;
            padding: 50px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--secondary);
        }

        .footer-section p, .footer-section a {
            color: #ccc;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: var(--secondary);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-icons a {
            font-size: 1.2rem;
            color: #ccc;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Theme Switcher */
        .theme-switcher {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--card-bg);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: var(--shadow);
            cursor: pointer;
            z-index: 99;
            transition: var(--transition);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: var(--shadow);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .close-modal {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--gray);
            border-radius: 4px;
            background-color: var(--light);
            color: var(--text);
        }

        /* Payment Methods */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .payment-method {
            border: 1px solid var(--gray);
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-method:hover {
            border-color: var(--primary);
        }

        .payment-method.active {
            border-color: var(--primary);
            background-color: rgba(52, 152, 219, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hamburger-menu {
                display: flex;
            }
            
            nav {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background-color: var(--header-bg);
                transition: var(--transition);
                z-index: 99;
                flex-direction: column;
                justify-content: flex-start;
                padding-top: 20px;
            }
            
            nav.active {
                left: 0;
            }
            
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            nav ul li {
                margin: 15px 0;
            }
            
            .auth-buttons {
                display: none;
            }
            
            .mobile-auth {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin-top: 20px;
            }
            
            .mobile-auth .btn {
                margin: 10px 0;
                width: 200px;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                padding: 10px 0;
            }
            
            .logo h1 {
                font-size: 1.3rem;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .plan-features li {
                justify-content: flex-start;
            }
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 4px;
            color: white;
            z-index: 10000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .notification.success {
            background-color: #2ecc71;
        }

        .notification.error {
            background-color: #e74c3c;
        }

        .notification.show {
            opacity: 1;
        }

        /* Verification Message */
        .verification-message {
            background-color: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        /* PWA Installation Prompt */
        .pwa-install-prompt {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            background-color: var(--card-bg);
            padding: 15px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: var(--transition);
        }

        .pwa-install-prompt.hidden {
            transform: translateY(150%);
        }

        .pwa-install-prompt p {
            margin-right: 15px;
            color: var(--text);
        }

        .pwa-buttons {
            display: flex;
            gap: 10px;
        }

        /* Mobile Auth Buttons */
        .mobile-auth {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjQwIiB2aWV3Qm94PSIwIDAgMTAwIDQwIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxwYXRoIGZpbGw9IiMzNDk4ZGIiIGQ9Ik0zMC44IDguM2MtMi42IDAtNC43IDIuMS00LjcgNC43YTIuMyAyLjMgMCAwIDAgNC42IDAgNC43IDQuNyAwIDAgMSA5LjQgMCA0LjcgNC43IDAgMSAxLTkuNCAwYzAtNC4xIDMuMy03LjQgNy40LTcuNGE3LjQgNy40IDAgMCAxIDAgMTQuOCA3LjQgNy40IDAgMCAxLTcuNC03LjRjMC0yLjYtMi4xLTQuNy00LjctNC43eiIvPjxwYXRoIGZpbGw9IiMyZWNjNzEiIGQ9Ik02MC44IDI0LjJjMi42IDAgNC43LTIuMSA0LjctNC43YTIuMyAyLjMgMCAwIDAtNC42IDAgNC43IDQuNyAwIDAgMS05LjQgMCA0LjcgNC43IDAgMSAxIDkuNCAwYzAgNC4xLTMuMyA3LjQtNy40IDcuNGE3LjQgNy40IDAgMCAxIDAtMTQuOCA3LjQgNy40IDAgMCAxIDcuNCA3LjRjMCAyLjYgMi4xIDQuNyA0LjcgNC43eiIvPjxwYXRoIGZpbGw9IiNlNzRjM2MiIGQ9Ik0zNSA0MGw1LTUuM0w0NSA0MEgzNXptMzAtMTQuN2wtNSA1LjNMNjUgMjV2NS4zem0tMjAgMEwxNSA0MGgxMGw1LTUuM3oiLz48L3N2Zz4=" alt="BANKERBETS Logo">
                    <h1>BANKERBETS</h1>
                </div>

                <button class="hamburger-menu" id="hamburger-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav id="main-nav">
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#predictions">Predictions</a></li>
                        <li><a href="#plans">Plans</a></li>
                        <li class="account-dropdown">
                            <a href="#" class="account-btn"><i class="fas fa-user"></i> Account</a>
                            <div class="dropdown-content">
                                <a href="#" id="login-btn">Sign In</a>
                                <a href="#" id="signup-btn">Sign Up</a>
                            </div>
                        </li>
                    </ul>
                    
                    <div class="mobile-auth">
                        <a href="#" class="btn btn-outline" id="mobile-login-btn">Login</a>
                        <a href="#" class="btn btn-primary" id="mobile-signup-btn">Sign Up</a>
                    </div>
                </nav>

                <div class="auth-buttons">
                    <a href="#" class="btn btn-outline" id="login-btn">Login</a>
                    <a href="#" class="btn btn-primary" id="signup-btn">Sign Up</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Verification Message (shown after signup) -->
    <div id="verification-message" class="verification-message container" style="display: none;">
        <h3>Verify Your Email Address</h3>
        <p>We've sent a verification email to <span id="user-email"></span>. Please check your inbox and click the verification link to activate your account.</p>
        <p>Didn't receive the email? <a href="#" id="resend-verification">Resend Verification Email</a></p>
    </div>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h2>Premium Sports Prediction Tips</h2>
            <p>Get accurate predictions for football matches worldwide. Our expert analysis and statistical models give you the edge you need to succeed.</p>
            <a href="#plans" class="btn btn-primary">View Plans</a>
        </div>
    </section>

    <!-- Plans Section -->
    <section id="plans">
        <div class="container">
            <h2 class="section-title">Subscription Plans</h2>
            <div class="plans">
                <div class="plan-card">
                    <h3>Daily Plan</h3>
                    <div class="plan-price">$9.99</div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 1 Day Access</li>
                        <li><i class="fas fa-check"></i> 3-5 Predictions Daily</li>
                        <li><i class="fas fa-check"></i> Email Notifications</li>
                        <li><i class="fas fa-check"></i> Basic Support</li>
                    </ul>
                    <a href="#" class="btn btn-primary buy-plan" data-plan="daily" data-price="9.99">Buy Now</a>
                </div>
                <div class="plan-card">
                    <h3>Weekly Plan</h3>
                    <div class="plan-price">$49.99</div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 7 Days Access</li>
                        <li><i class="fas fa-check"></i> 5-7 Predictions Daily</li>
                        <li><i class="fas fa-check"></i> Premium Analysis</li>
                        <li><i class="fas fa-check"></i> Priority Support</li>
                        <li><i class="fas fa-check"></i> Download Tips as Image</li>
                    </ul>
                    <a href="#" class="btn btn-primary buy-plan" data-plan="weekly" data-price="49.99">Buy Now</a>
                </div>
                <div class="plan-card">
                    <h3>Monthly Plan</h3>
                    <div class="plan-price">$149.99</div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> 30 Days Access</li>
                        <li><i class="fas fa-check"></i> 7-10 Predictions Daily</li>
                        <li><i class="fas fa-check"></i> In-depth Analysis</li>
                        <li><i class="fas fa-check"></i> 24/7 Support</li>
                        <li><i class="fas fa-check"></i> Multiple Format Downloads</li>
                        <li><i class="fas fa-check"></i> Exclusive Content</li>
                    </ul>
                    <a href="#" class="btn btn-primary buy-plan" data-plan="monthly" data-price="149.99">Buy Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Past Predictions Section -->
    <section id="predictions">
        <div class="container">
            <h2 class="section-title">Past Predictions Performance</h2>
            <div class="predictions">
                <div class="prediction-filters">
                    <button class="filter-btn active">All</button>
                    <button class="filter-btn">Today</button>
                    <button class="filter-btn">Yesterday</button>
                    <button class="filter-btn">Last Week</button>
                </div>
                <div class="prediction-list">
                    <div class="prediction-card won">
                        <div class="match-info">
                            <div class="teams">Manchester United vs Chelsea</div>
                            <div class="league">Premier League</div>
                        </div>
                        <div class="prediction-text">Prediction: Over 2.5 Goals</div>
                        <div class="prediction-result">
                            <div class="result">Result: 3-1</div>
                            <div class="result-badge badge-won">WON</div>
                        </div>
                    </div>
                    <div class="prediction-card lost">
                        <div class="match-info">
                            <div class="teams">Barcelona vs Real Madrid</div>
                            <div class="league">La Liga</div>
                        </div>
                        <div class="prediction-text">Prediction: Barcelona Win</div>
                        <div class="prediction-result">
                            <div class="result">Result: 1-2</div>
                            <div class="result-badge badge-lost">LOST</div>
                        </div>
                    </div>
                    <div class="prediction-card won">
                        <div class="match-info">
                            <div class="teams">Bayern Munich vs Dortmund</div>
                            <div class="league">Bundesliga</div>
                        </div>
                        <div class="prediction-text">Prediction: Both Teams to Score</div>
                        <div class="prediction-result">
                            <div class="result">Result: 3-2</div>
                            <div class="result-badge badge-won">WON</div>
                        </div>
                    </div>
                    <div class="prediction-card won">
                        <div class="match-info">
                            <div class="teams">PSG vs Lyon</div>
                            <div class="league">Ligue 1</div>
                        </div>
                        <div class="prediction-text">Prediction: PSG -1.5</div>
                        <div class="prediction-result">
                            <div class="result">Result: 4-0</div>
                            <div class="result-badge badge-won">WON</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>BANKERBETS provides expert sports betting predictions and tips to help you make informed decisions.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="#home">Home</a>
                    <a href="#predictions">Predictions</a>
                    <a href="#plans">Plans</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-envelope"></i> support@bankerbets.com</p>
                    <p><i class="fas fa-phone"></i> +1 (123) 456-7890</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <span id="current-year">2025</span> BANKERBETS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Theme Switcher -->
    <div class="theme-switcher" id="theme-switcher">
        <i class="fas fa-moon"></i>
    </div>

    <!-- Login Modal -->
    <div class="modal" id="login-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Login</h2>
                <span class="close-modal">&times;</span>
            </div>
            <form id="login-form" action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" id="login-csrf-token">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <div style="margin-top: 15px; text-align: center;">
                    <a href="#" id="forgot-password">Forgot Password?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal" id="signup-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create Account</h2>
                <span class="close-modal">&times;</span>
            </div>
            <form id="signup-form" action="auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="csrf_token" id="signup-csrf-token">
                <div class="form-group">
                    <label for="signup-name">Full Name</label>
                    <input type="text" id="signup-name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="signup-email">Email</label>
                    <input type="email" id="signup-email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="signup-password">Password</label>
                    <input type="password" id="signup-password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="signup-confirm-password">Confirm Password</label>
                    <input type="password" id="signup-confirm-password" name="confirm_password" required>
                </div>
                <div class="form-group">
                    <label for="signup-referral">Referral Code (Optional)</label>
                    <input type="text" id="signup-referral" name="referral_code">
                </div>
                <button type="submit" class="btn btn-primary">Sign Up</button>
            </form>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal" id="payment-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Complete Payment</h2>
                <span class="close-modal">&times;</span>
            </div>
            <div class="selected-plan">
                <h3 id="payment-plan-name">Weekly Plan</h3>
                <p id="payment-plan-price">$49.99</p>
            </div>
            <div class="payment-methods">
                <div class="payment-method active" data-method="crypto">
                    <i class="fab fa-bitcoin fa-2x"></i>
                    <p>Crypto</p>
                </div>
                <div class="payment-method" data-method="paypal">
                    <i class="fab fa-paypal fa-2x"></i>
                    <p>PayPal</p>
                </div>
                <div class="payment-method" data-method="stripe">
                    <i class="fab fa-cc-stripe fa-2x"></i>
                    <p>Stripe</p>
                </div>
                <div class="payment-method" data-method="paystack">
                    <i class="fas fa-credit-card fa-2x"></i>
                    <p>Paystack</p>
                </div>
            </div>
            <div id="crypto-payment" class="payment-details">
                <div class="form-group">
                    <label>Select Cryptocurrency</label>
                    <select id="crypto-currency">
                        <option value="btc">Bitcoin (BTC)</option>
                        <option value="eth">Ethereum (ETH)</option>
                        <option value="usdt">Tether (USDT)</option>
                        <option value="bnb">Binance Coin (BNB)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Wallet Address</label>
                    <input type="text" value="1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa" readonly>
                </div>
                <p>Send exact amount to this address. Payment will be confirmed after 3 network confirmations.</p>
            </div>
            <div id="other-payment" class="payment-details" style="display: none;">
                <div class="form-group">
                    <label for="card-number">Card Number</label>
                    <input type="text" id="card-number" placeholder="1234 5678 9012 3456">
                <div class="form-group">
                    <label for="card-expiry">Expiry Date</label>
                    <input type="text" id="card-expiry" placeholder="MM/YY">
                </div>
                <div class="form-group">
                    <label for="card-cvc">CVC</label>
                    <input type="text" id="card-cvc" placeholder="123">
                </div>
            </div>
            <button id="complete-payment" class="btn btn-primary">Complete Payment</button>
        </div>
    </div>

    <!-- PWA Install Prompt -->
    <div class="pwa-install-prompt hidden" id="pwa-prompt">
        <p>Install our app for better experience</p>
        <div class="pwa-buttons">
            <button class="btn btn-outline" id="pwa-dismiss">Dismiss</button>
            <button class="btn btn-primary" id="pwa-install">Install</button>
        </div>
    </div>

    <!-- Notification -->
    <div class="notification hidden" id="notification"></div>

    <script>
        // Set current year for copyright
        document.getElementById('current-year').textContent = new Date().getFullYear();

        // Get CSRF token from server
        async function getCsrfToken() {
            try {
                const response = await fetch('get_csrf.php');
                const data = await response.json();
                if (data.csrf_token) {
                    // Set CSRF tokens in forms
                    document.getElementById('login-csrf-token').value = data.csrf_token;
                    document.getElementById('signup-csrf-token').value = data.csrf_token;
                }
            } catch (error) {
                console.error('Error fetching CSRF token:', error);
            }
        }

        // Theme Switcher
        const themeSwitcher = document.getElementById('theme-switcher');
        const body = document.body;
        
        themeSwitcher.addEventListener('click', () => {
            body.classList.toggle('dark-theme');
            if (body.classList.contains('dark-theme')) {
                themeSwitcher.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                themeSwitcher.innerHTML = '<i class="fas fa-moon"></i>';
            }
        });

        // Hamburger menu functionality
        const hamburgerMenu = document.getElementById('hamburger-menu');
        const mainNav = document.getElementById('main-nav');
        
        hamburgerMenu.addEventListener('click', () => {
            hamburgerMenu.classList.toggle('active');
            mainNav.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!hamburgerMenu.contains(e.target) && !mainNav.contains(e.target) && mainNav.classList.contains('active')) {
                hamburgerMenu.classList.remove('active');
                mainNav.classList.remove('active');
            }
        });

        // Modal functionality
        const loginBtn = document.getElementById('login-btn');
        const mobileLoginBtn = document.getElementById('mobile-login-btn');
        const signupBtn = document.getElementById('signup-btn');
        const mobileSignupBtn = document.getElementById('mobile-signup-btn');
        const loginModal = document.getElementById('login-modal');
        const signupModal = document.getElementById('signup-modal');
        const paymentModal = document.getElementById('payment-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal');
        const buyPlanButtons = document.querySelectorAll('.buy-plan');
        
        loginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            getCsrfToken();
            loginModal.style.display = 'flex';
        });
        
        mobileLoginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            getCsrfToken();
            loginModal.style.display = 'flex';
            hamburgerMenu.classList.remove('active');
            mainNav.classList.remove('active');
        });
        
        signupBtn.addEventListener('click', (e) => {
            e.preventDefault();
            getCsrfToken();
            signupModal.style.display = 'flex';
        });
        
        mobileSignupBtn.addEventListener('click', (e) => {
            e.preventDefault();
            getCsrfToken();
            signupModal.style.display = 'flex';
            hamburgerMenu.classList.remove('active');
            mainNav.classList.remove('active');
        });
        
        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                loginModal.style.display = 'none';
                signupModal.style.display = 'none';
                paymentModal.style.display = 'none';
            });
        });
        
        buyPlanButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const plan = button.getAttribute('data-plan');
                const price = button.getAttribute('data-price');
                
                document.getElementById('payment-plan-name').textContent = `${plan.charAt(0).toUpperCase() + plan.slice(1)} Plan`;
                document.getElementById('payment-plan-price').textContent = `$${price}`;
                
                paymentModal.style.display = 'flex';
            });
        });

        // Payment method selection
        const paymentMethods = document.querySelectorAll('.payment-method');
        const cryptoPayment = document.getElementById('crypto-payment');
        const otherPayment = document.getElementById('other-payment');
        
        paymentMethods.forEach(method => {
            method.addEventListener('click', () => {
                paymentMethods.forEach(m => m.classList.remove('active'));
                method.classList.add('active');
                
                if (method.getAttribute('data-method') === 'crypto') {
                    cryptoPayment.style.display = 'block';
                    otherPayment.style.display = 'none';
                } else {
                    cryptoPayment.style.display = 'none';
                    otherPayment.style.display = 'block';
                }
            });
        });

        // Form submissions with AJAX
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showNotification('Login successful!', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    if (data.message.includes('verify')) {
                        // Show verification message
                        document.getElementById('user-email').textContent = document.getElementById('login-email').value;
                        document.getElementById('verification-message').style.display = 'block';
                        showNotification('Please verify your email address first.', 'error');
                    } else {
                        showNotification('Login failed: ' + data.message, 'error');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Login failed. Please try again.', 'error');
            }
        });
        
        document.getElementById('signup-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('signup-password').value;
            const confirmPassword = document.getElementById('signup-confirm-password').value;
            
            if (password !== confirmPassword) {
                showNotification('Passwords do not match', 'error');
                return;
            }
            
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Show verification message
                    document.getElementById('user-email').textContent = document.getElementById('signup-email').value;
                    document.getElementById('verification-message').style.display = 'block';
                    document.getElementById('signup-modal').style.display = 'none';
                    showNotification('Registration successful! Please check your email for verification.', 'success');
                } else {
                    showNotification('Registration failed: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Registration failed. Please try again.', 'error');
            }
        });

        // Resend verification email
        document.getElementById('resend-verification').addEventListener('click', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('user-email').textContent;
            
            try {
                const formData = new FormData();
                formData.append('action', 'resend_verification');
                formData.append('email', email);
                
                // Get CSRF token first
                await getCsrfToken();
                formData.append('csrf_token', document.getElementById('signup-csrf-token').value);
                
                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showNotification('Verification email sent! Please check your inbox.', 'success');
                } else {
                    showNotification('Failed to send verification email: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Failed to send verification email. Please try again.', 'error');
            }
        });

        // Forgot password functionality
        document.getElementById('forgot-password').addEventListener('click', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('login-email').value;
            if (!email) {
                showNotification('Please enter your email address first', 'error');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'forgot_password');
                formData.append('email', email);
                
                // Get CSRF token first
                await getCsrfToken();
                formData.append('csrf_token', document.getElementById('login-csrf-token').value);
                
                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showNotification('Password reset instructions sent to your email', 'success');
                } else {
                    showNotification('Failed to send password reset: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Failed to send password reset. Please try again.', 'error');
            }
        });
        
        document.getElementById('complete-payment').addEventListener('click', () => {
            showNotification('Payment processing would be implemented with payment gateway API.', 'success');
            setTimeout(() => {
                paymentModal.style.display = 'none';
            }, 2000);
        });

        // Filter Buttons
        const filterButtons = document.querySelectorAll('.filter-btn');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                // Here you would filter predictions based on the selected filter
            });
        });

        // Show notification function
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type} show`;
            
            setTimeout(() => {
                notification.className = 'notification hidden';
            }, 3000);
        }

        // PWA Install Prompt (simplified version)
        let deferredPrompt;
        const pwaPrompt = document.getElementById('pwa-prompt');
        const pwaInstallBtn = document.getElementById('pwa-install');
        const pwaDismissBtn = document.getElementById('pwa-dismiss');
        
        // Simulate PWA install prompt (in a real scenario, this would be triggered by the browser)
        setTimeout(() => {
            pwaPrompt.classList.remove('hidden');
        }, 5000);
        
        pwaDismissBtn.addEventListener('click', () => {
            pwaPrompt.classList.add('hidden');
        });
        
        pwaInstallBtn.addEventListener('click', async () => {
            pwaPrompt.classList.add('hidden');
            // Here you would handle the PWA installation
            showNotification('App installation triggered!', 'success');
        });

        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === loginModal) loginModal.style.display = 'none';
            if (e.target === signupModal) signupModal.style.display = 'none';
            if (e.target === paymentModal) paymentModal.style.display = 'none';
        });

        // Get CSRF token on page load
        getCsrfToken();
    </script>
</body>
</html>