<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Millennium Model School - Shaping Tomorrow's Leaders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: #0a0a0a;
        }

        /* Custom CSS Variables */
        :root {
            --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            --secondary-gradient: linear-gradient(135deg, #ff006e 0%, #8338ec 100%);
            --accent-gradient: linear-gradient(135deg, #06ffa5 0%, #00d4ff 100%);
            --dark-gradient: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --neon-purple: #8b5cf6;
            --neon-blue: #06b6d4;
            --neon-pink: #ec4899;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(45deg, #0f0f23, #1a1a2e, #16213e);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            background: var(--neon-purple);
            border-radius: 50%;
            opacity: 0.1;
            animation: float-particle 20s infinite linear;
        }

        @keyframes float-particle {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.1;
            }
            90% {
                opacity: 0.1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Glassmorphism Navbar */
        .navbar-glass {
            background: rgba(15, 15, 35, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(139, 92, 246, 0.2);
            box-shadow: 0 8px 32px rgba(139, 92, 246, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-glass.scrolled {
            background: rgba(15, 15, 35, 0.95);
            box-shadow: 0 12px 40px rgba(139, 92, 246, 0.2);
            border-bottom: 1px solid rgba(139, 92, 246, 0.3);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link {
            font-weight: 500;
            color: #e2e8f0 !important;
            position: relative;
            transition: all 0.3s ease;
            margin: 0 10px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -5px;
            left: 50%;
            background: var(--accent-gradient);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(6, 255, 165, 0.5);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link:hover {
            color: #06ffa5 !important;
            transform: translateY(-2px);
            text-shadow: 0 0 10px rgba(6, 255, 165, 0.3);
        }

        /* Hero Section */
        .hero-section {
            background: var(--dark-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(6, 255, 165, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(236, 72, 153, 0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .school-illustration {
            position: relative;
            z-index: 2;
        }

        .neon-glow {
            filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.5));
            animation: pulse-glow 3s ease-in-out infinite alternate;
        }

        @keyframes pulse-glow {
            from { filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.5)); }
            to { filter: drop-shadow(0 0 30px rgba(139, 92, 246, 0.8)); }
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            animation: slideInUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            color: rgba(226, 232, 240, 0.8);
            margin-bottom: 2rem;
            animation: slideInUp 1s ease-out 0.2s both;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Buttons */
        .btn-neon {
            background: var(--secondary-gradient);
            border: none;
            color: white;
            font-weight: 600;
            padding: 15px 35px;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(255, 0, 110, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-neon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-neon:hover::before {
            left: 100%;
        }

        .btn-neon:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 0, 110, 0.5);
            color: white;
        }

        .btn-outline-neon {
            background: transparent;
            border: 2px solid rgba(6, 255, 165, 0.5);
            color: #06ffa5;
            font-weight: 600;
            padding: 15px 35px;
            border-radius: 50px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-outline-neon:hover {
            background: rgba(6, 255, 165, 0.1);
            border-color: #06ffa5;
            transform: translateY(-3px);
            color: #06ffa5;
            box-shadow: 0 0 20px rgba(6, 255, 165, 0.3);
        }

        /* Cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
            color: #1a1a2e;
        }

        .glass-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.3);
            background: rgba(255, 255, 255, 1);
            border-color: rgba(139, 92, 246, 0.4);
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.15);
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 92, 246, 0.2);
            height: 100%;
            color: #1a1a2e;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(139, 92, 246, 0.25);
            border-color: rgba(139, 92, 246, 0.4);
            background: rgba(255, 255, 255, 1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: 1.5rem;
        }

        .icon-gradient-1 { background: var(--primary-gradient); }
        .icon-gradient-2 { background: var(--secondary-gradient); }
        .icon-gradient-3 { background: var(--accent-gradient); }
        .icon-gradient-4 { background: var(--purple-gradient); }

        /* Section Styling */
        .section-padding {
            padding: 100px 0;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-bottom: 3rem;
        }

        .dark-section {
            background: rgba(15, 15, 35, 0.5);
            backdrop-filter: blur(10px);
        }

        /* Programs Section */
        .program-card {
            background: rgba(15, 15, 35, 0.8);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            border-left: 4px solid;
            height: 100%;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        .program-card.elementary { border-left-color: #8b5cf6; }
        .program-card.middle { border-left-color: #ec4899; }
        .program-card.high { border-left-color: #06b6d4; }
        .program-card.special { border-left-color: #06ffa5; }

        /* News Cards */
        .news-card {
            background: rgba(15, 15, 35, 0.9);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(139, 92, 246, 0.3);
            border-color: rgba(139, 92, 246, 0.4);
        }

        .news-image {
            height: 200px;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
        }

        /* Contact Section */
        .contact-section {
            background: var(--dark-gradient);
            color: white;
        }

        .contact-card {
            background: rgba(15, 15, 35, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 20px;
            padding: 2rem;
        }

        .form-control {
            background: rgba(15, 15, 35, 0.8);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 10px;
            color: #e2e8f0;
            padding: 12px 15px;
        }

        .form-control:focus {
            background: rgba(15, 15, 35, 0.9);
            border-color: #8b5cf6;
            box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.25);
            color: #e2e8f0;
        }

        .form-control::placeholder {
            color: rgba(226, 232, 240, 0.5);
        }

        /* Footer */
        .footer {
            background: #0a0a0a;
            color: white;
            padding: 2rem 0;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
        }

        /* Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in-up.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Text Colors for Dark Theme */
        .text-light-custom {
            color: #e2e8f0 !important;
        }

        .text-muted-custom {
            color: #94a3b8 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
        }

        /* Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--dark-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(139, 92, 246, 0.3);
            border-top: 3px solid #8b5cf6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-glass fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <i class="fas fa-graduation-cap me-2"></i>Millennium Model School
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-light"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#activities">Activities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#programs">Programs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#admissions">Admissions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#facilities">Facilities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#news">News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="particles">
            <div class="particle" style="left: 10%; width: 4px; height: 4px; animation-delay: 0s;"></div>
            <div class="particle" style="left: 20%; width: 6px; height: 6px; animation-delay: 2s;"></div>
            <div class="particle" style="left: 30%; width: 3px; height: 3px; animation-delay: 4s;"></div>
            <div class="particle" style="left: 40%; width: 5px; height: 5px; animation-delay: 6s;"></div>
            <div class="particle" style="left: 50%; width: 4px; height: 4px; animation-delay: 8s;"></div>
            <div class="particle" style="left: 60%; width: 6px; height: 6px; animation-delay: 10s;"></div>
            <div class="particle" style="left: 70%; width: 3px; height: 3px; animation-delay: 12s;"></div>
            <div class="particle" style="left: 80%; width: 5px; height: 5px; animation-delay: 14s;"></div>
            <div class="particle" style="left: 90%; width: 4px; height: 4px; animation-delay: 16s;"></div>
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Welcome to Millennium Model School</h1>
                        <p class="hero-subtitle">Shaping tomorrow's leaders through innovative education, cutting-edge technology, and holistic development since 2000.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <button class="btn btn-neon" onclick="scrollToSection('admissions')">
                                <i class="fas fa-rocket me-2"></i>Apply Now
                            </button>
                            <button class="btn btn-outline-neon" onclick="scrollToSection('about')">
                                <i class="fas fa-play me-2"></i>Learn More
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="school-illustration text-center">
                        <svg class="neon-glow" width="500" height="400" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                            <!-- School Building -->
                            <defs>
                                <linearGradient id="buildingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                                </linearGradient>
                                <linearGradient id="roofGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#ec4899;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                </linearGradient>
                                <linearGradient id="windowGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#06ffa5;stop-opacity:0.8" />
                                    <stop offset="100%" style="stop-color:#00d4ff;stop-opacity:0.8" />
                                </linearGradient>
                            </defs>
                            
                            <!-- Main Building -->
                            <rect x="100" y="150" width="300" height="200" fill="url(#buildingGrad)" rx="10"/>
                            
                            <!-- Roof -->
                            <polygon points="80,150 250,80 420,150" fill="url(#roofGrad)"/>
                            
                            <!-- Windows -->
                            <rect x="130" y="180" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            <rect x="190" y="180" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            <rect x="270" y="180" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            <rect x="330" y="180" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            
                            <rect x="130" y="260" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            <rect x="190" y="260" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            <rect x="270" y="260" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            <rect x="330" y="260" width="40" height="50" fill="url(#windowGrad)" rx="5"/>
                            
                            <!-- Door -->
                            <rect x="235" y="280" width="30" height="70" fill="#1a1a2e" rx="15"/>
                            <circle cx="260" cy="315" r="2" fill="#06ffa5"/>
                            
                            <!-- Flag Pole -->
                            <line x1="50" y1="100" x2="50" y2="300" stroke="#e2e8f0" stroke-width="3"/>
                            <rect x="55" y="110" width="40" height="25" fill="url(#roofGrad)" rx="2"/>
                            
                            <!-- Trees -->
                            <circle cx="30" cy="320" r="25" fill="#06ffa5" opacity="0.7"/>
                            <rect x="27" y="320" width="6" height="30" fill="#8b5cf6"/>
                            
                            <circle cx="450" cy="320" r="25" fill="#06ffa5" opacity="0.7"/>
                            <rect x="447" y="320" width="6" height="30" fill="#8b5cf6"/>
                            
                            <!-- Students (Simple figures) -->
                            <circle cx="150" cy="340" r="8" fill="#ec4899"/>
                            <rect x="146" y="348" width="8" height="15" fill="#06b6d4" rx="4"/>
                            
                            <circle cx="180" cy="340" r="8" fill="#06ffa5"/>
                            <rect x="176" y="348" width="8" height="15" fill="#8b5cf6" rx="4"/>
                            
                            <circle cx="320" cy="340" r="8" fill="#00d4ff"/>
                            <rect x="316" y="348" width="8" height="15" fill="#ec4899" rx="4"/>
                            
                            <!-- Floating Elements -->
                            <circle cx="80" cy="120" r="3" fill="#06ffa5" opacity="0.6">
                                <animate attributeName="cy" values="120;110;120" dur="3s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="420" cy="130" r="4" fill="#ec4899" opacity="0.6">
                                <animate attributeName="cy" values="130;120;130" dur="4s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="60" cy="200" r="2" fill="#00d4ff" opacity="0.6">
                                <animate attributeName="cy" values="200;190;200" dur="5s" repeatCount="indefinite"/>
                            </circle>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title fade-in-up">About Our School</h2>
                    <p class="section-subtitle fade-in-up">Committed to providing exceptional education that prepares students for success in an ever-changing world.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center fade-in-up">
                        <div class="feature-icon icon-gradient-1 mx-auto">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">Academic Excellence</h4>
                        <p style="color: #64748b;">Rigorous curriculum designed to challenge and inspire students to reach their full potential with personalized learning paths.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center fade-in-up">
                        <div class="feature-icon icon-gradient-2 mx-auto">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">Supportive Community</h4>
                        <p style="color: #64748b;">A nurturing environment where every student feels valued and supported in their educational journey.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center fade-in-up">
                        <div class="feature-icon icon-gradient-3 mx-auto">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">Character Development</h4>
                        <p style="color: #64748b;">Building not just academic skills, but also character, leadership, and social responsibility for future leaders.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center fade-in-up">
                        <div class="feature-icon icon-gradient-4 mx-auto">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">Innovation Hub</h4>
                        <p style="color: #64748b;">State-of-the-art facilities and technology integration to prepare students for the digital future.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Activities Section -->
    <section id="activities" class="section-padding" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title fade-in-up" style="color: #1a1a2e;">Modern Learning Activities</h2>
                    <p class="section-subtitle fade-in-up" style="color: #64748b;">Engaging 21st-century learning experiences that prepare students for the future</p>
                </div>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card text-center fade-in-up">
                        <div class="mb-4">
                            <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="robotGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <rect x="30" y="40" width="40" height="35" fill="url(#robotGrad)" rx="5"/>
                                <circle cx="40" cy="50" r="3" fill="#fff"/>
                                <circle cx="60" cy="50" r="3" fill="#fff"/>
                                <rect x="45" y="58" width="10" height="4" fill="#fff" rx="2"/>
                                <rect x="25" y="45" width="8" height="15" fill="url(#robotGrad)" rx="4"/>
                                <rect x="67" y="45" width="8" height="15" fill="url(#robotGrad)" rx="4"/>
                                <rect x="40" y="75" width="8" height="15" fill="url(#robotGrad)" rx="4"/>
                                <rect x="52" y="75" width="8" height="15" fill="url(#robotGrad)" rx="4"/>
                            </svg>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">AI & Robotics Lab</h4>
                        <p style="color: #64748b;">Students explore artificial intelligence, machine learning, and robotics through hands-on projects and coding challenges.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card text-center fade-in-up">
                        <div class="mb-4">
                            <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="vrGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#ec4899;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <ellipse cx="50" cy="45" rx="25" ry="15" fill="url(#vrGrad)"/>
                                <rect x="35" y="35" width="30" height="20" fill="none" stroke="#fff" stroke-width="2" rx="10"/>
                                <circle cx="42" cy="45" r="4" fill="#fff" opacity="0.8"/>
                                <circle cx="58" cy="45" r="4" fill="#fff" opacity="0.8"/>
                                <rect x="20" y="42" width="8" height="6" fill="url(#vrGrad)" rx="3"/>
                                <rect x="72" y="42" width="8" height="6" fill="url(#vrGrad)" rx="3"/>
                            </svg>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">Virtual Reality Learning</h4>
                        <p style="color: #64748b;">Immersive VR experiences bring history, science, and geography to life, making learning interactive and memorable.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card text-center fade-in-up">
                        <div class="mb-4">
                            <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="greenGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#06ffa5;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#00d4ff;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <circle cx="50" cy="50" r="20" fill="url(#greenGrad)" opacity="0.3"/>
                                <path d="M35 60 Q50 40 65 60" fill="none" stroke="url(#greenGrad)" stroke-width="3"/>
                                <circle cx="40" cy="45" r="3" fill="url(#greenGrad)"/>
                                <circle cx="50" cy="35" r="3" fill="url(#greenGrad)"/>
                                <circle cx="60" cy="45" r="3" fill="url(#greenGrad)"/>
                                <rect x="45" y="65" width="10" height="15" fill="url(#greenGrad)" rx="2"/>
                            </svg>
                        </div>
                        <h4 class="mb-3" style="color: #1a1a2e;">Eco-Innovation Projects</h4>
                        <p style="color: #64748b;">Students develop sustainable solutions for environmental challenges through green technology and renewable energy projects.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title fade-in-up">Our Programs</h2>
                    <p class="section-subtitle fade-in-up">Comprehensive educational programs designed for every stage of learning</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="program-card elementary fade-in-up">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-child me-3 fs-3" style="color: #8b5cf6;"></i>
                            <h5 class="mb-0 text-light-custom">Elementary (K-5)</h5>
                        </div>
                        <p class="text-muted-custom mb-3">Building strong foundations in literacy, numeracy, and social skills through interactive learning.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Interactive Learning</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Small Class Sizes</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Creative Arts</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="program-card middle fade-in-up">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-book me-3 fs-3" style="color: #ec4899;"></i>
                            <h5 class="mb-0 text-light-custom">Middle School (6-8)</h5>
                        </div>
                        <p class="text-muted-custom mb-3">Preparing students for high school with advanced coursework and extracurricular activities.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Advanced Curriculum</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Leadership Programs</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Sports Teams</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="program-card high fade-in-up">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-university me-3 fs-3" style="color: #06b6d4;"></i>
                            <h5 class="mb-0 text-light-custom">High School (9-12)</h5>
                        </div>
                        <p class="text-muted-custom mb-3">College preparatory curriculum with AP courses and comprehensive career guidance.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">AP Courses</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">College Prep</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Career Counseling</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="program-card special fade-in-up">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-rocket me-3 fs-3" style="color: #06ffa5;"></i>
                            <h5 class="mb-0 text-light-custom">Special Programs</h5>
                        </div>
                        <p class="text-muted-custom mb-3">STEM, Arts, Athletics, and enrichment programs for diverse interests and talents.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">STEM Labs</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Arts Studio</span></li>
                            <li><i class="fas fa-check me-2" style="color: #06ffa5;"></i><span class="text-muted-custom">Athletics</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section id="admissions" class="section-padding dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title fade-in-up">Admissions</h2>
                    <p class="section-subtitle fade-in-up">Join our community of learners and start your journey to excellence</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="fade-in-up">
                        <h3 class="mb-4 text-light-custom">Application Process</h3>
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex align-items-center justify-content-center me-3 rounded-circle" style="width: 50px; height: 50px; min-width: 50px; background: var(--primary-gradient);">
                                        <span class="fw-bold text-white">1</span>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 text-light-custom">Submit Application</h5>
                                        <p class="text-muted-custom">Complete our comprehensive online application form with all required documents and transcripts.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex align-items-center justify-content-center me-3 rounded-circle" style="width: 50px; height: 50px; min-width: 50px; background: var(--secondary-gradient);">
                                        <span class="fw-bold text-white">2</span>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 text-light-custom">Campus Visit</h5>
                                        <p class="text-muted-custom">Schedule a personalized campus tour and meet with our dedicated admissions team.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex align-items-center justify-content-center me-3 rounded-circle" style="width: 50px; height: 50px; min-width: 50px; background: var(--accent-gradient);">
                                        <span class="fw-bold text-white">3</span>
                                    </div>
                                    <div>
                                        <h5 class="mb-2 text-light-custom">Assessment & Interview</h5>
                                        <p class="text-muted-custom">Complete age-appropriate assessment and participate in our friendly interview process.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="feature-card fade-in-up">
                        <h4 class="mb-4 text-center text-light-custom">Request Information</h4>
                        <form id="infoForm">
                            <div class="mb-3">
                                <label class="form-label text-light-custom">Parent/Guardian Name</label>
                                <input type="text" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-light-custom">Email Address</label>
                                <input type="email" class="form-control" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-light-custom">Phone Number</label>
                                <input type="tel" class="form-control" placeholder="Enter your phone number" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-light-custom">Student Grade Level</label>
                                <select class="form-control" required>
                                    <option value="">Select Grade Level</option>
                                    <option value="k">Kindergarten</option>
                                    <option value="1-5">Elementary (1-5)</option>
                                    <option value="6-8">Middle School (6-8)</option>
                                    <option value="9-12">High School (9-12)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-neon w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Information Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Facilities Section -->
    <section id="facilities" class="section-padding" style="background: rgba(255, 255, 255, 0.95);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title fade-in-up" style="color: #1a1a2e;">World-Class Facilities</h2>
                    <p class="section-subtitle fade-in-up" style="color: #64748b;">State-of-the-art infrastructure designed for modern learning</p>
                </div>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-lg-6 col-md-6">
                    <div class="glass-card fade-in-up">
                        <div class="row align-items-center">
                            <div class="col-4">
                                <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="smartGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                    <rect x="20" y="30" width="60" height="40" fill="url(#smartGrad)" rx="5"/>
                                    <rect x="25" y="35" width="50" height="25" fill="#fff" rx="3"/>
                                    <circle cx="35" cy="45" r="2" fill="url(#smartGrad)"/>
                                    <circle cx="45" cy="45" r="2" fill="url(#smartGrad)"/>
                                    <circle cx="55" cy="45" r="2" fill="url(#smartGrad)"/>
                                    <rect x="30" y="50" width="40" height="2" fill="url(#smartGrad)" rx="1"/>
                                    <rect x="45" y="70" width="10" height="8" fill="url(#smartGrad)" rx="2"/>
                                </svg>
                            </div>
                            <div class="col-8">
                                <h5 style="color: #1a1a2e;">Smart Classrooms</h5>
                                <p style="color: #64748b; margin: 0;">Interactive whiteboards, tablets, and AI-powered learning systems</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="glass-card fade-in-up">
                        <div class="row align-items-center">
                            <div class="col-4">
                                <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="labGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#ec4899;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                    <ellipse cx="35" cy="45" rx="8" ry="15" fill="url(#labGrad)" opacity="0.7"/>
                                    <ellipse cx="50" cy="40" rx="6" ry="12" fill="url(#labGrad)" opacity="0.8"/>
                                    <ellipse cx="65" cy="48" rx="7" ry="18" fill="url(#labGrad)" opacity="0.6"/>
                                    <rect x="30" y="60" width="10" height="15" fill="url(#labGrad)" rx="2"/>
                                    <rect x="45" y="52" width="10" height="15" fill="url(#labGrad)" rx="2"/>
                                    <rect x="60" y="66" width="10" height="15" fill="url(#labGrad)" rx="2"/>
                                </svg>
                            </div>
                            <div class="col-8">
                                <h5 style="color: #1a1a2e;">Science Labs</h5>
                                <p style="color: #64748b; margin: 0;">Advanced chemistry, physics, and biology laboratories</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="glass-card fade-in-up">
                        <div class="row align-items-center">
                            <div class="col-4">
                                <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="sportsGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#06ffa5;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#00d4ff;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                    <circle cx="50" cy="50" r="18" fill="none" stroke="url(#sportsGrad)" stroke-width="3"/>
                                    <path d="M35 35 L65 65 M65 35 L35 65" stroke="url(#sportsGrad)" stroke-width="2"/>
                                    <circle cx="50" cy="50" r="8" fill="url(#sportsGrad)" opacity="0.3"/>
                                </svg>
                            </div>
                            <div class="col-8">
                                <h5 style="color: #1a1a2e;">Sports Complex</h5>
                                <p style="color: #64748b; margin: 0;">Olympic-size pool, gymnasium, and outdoor sports fields</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="glass-card fade-in-up">
                        <div class="row align-items-center">
                            <div class="col-4">
                                <svg width="80" height="80" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="artGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#f59e0b;stop-opacity:1" />
                                            <stop offset="100%" style="stop-color:#ec4899;stop-opacity:1" />
                                        </linearGradient>
                                    </defs>
                                    <rect x="30" y="35" width="40" height="30" fill="none" stroke="url(#artGrad)" stroke-width="3" rx="5"/>
                                    <circle cx="40" cy="45" r="3" fill="url(#artGrad)"/>
                                    <path d="M45 50 Q55 40 65 50" fill="none" stroke="url(#artGrad)" stroke-width="2"/>
                                    <rect x="35" y="70" width="30" height="3" fill="url(#artGrad)" rx="1"/>
                                </svg>
                            </div>
                            <div class="col-8">
                                <h5 style="color: #1a1a2e;">Creative Arts Studio</h5>
                                <p style="color: #64748b; margin: 0;">Music rooms, art studios, and digital media production</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title fade-in-up">Latest News</h2>
                    <p class="section-subtitle fade-in-up">Stay updated with school events, achievements, and announcements</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="news-card fade-in-up">
                        <div class="news-image">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="p-4">
                            <div class="text-muted-custom small mb-2">
                                <i class="fas fa-calendar me-1"></i>March 15, 2024
                            </div>
                            <h5 class="mb-3 text-light-custom">Science Fair Winners Announced</h5>
                            <p class="text-muted-custom">Our students excel at the regional science fair with innovative projects in renewable energy and biotechnology, bringing home multiple awards.</p>
                            <a href="#" class="btn btn-outline-neon btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="news-card fade-in-up">
                        <div class="news-image" style="background: var(--secondary-gradient);">
                            <i class="fas fa-theater-masks"></i>
                        </div>
                        <div class="p-4">
                            <div class="text-muted-custom small mb-2">
                                <i class="fas fa-calendar me-1"></i>March 10, 2024
                            </div>
                            <h5 class="mb-3 text-light-custom">Spring Theater Production</h5>
                            <p class="text-muted-custom">Don't miss our upcoming production of "A Midsummer Night's Dream" featuring our talented drama students in the new auditorium.</p>
                            <a href="#" class="btn btn-outline-neon btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="news-card fade-in-up">
                        <div class="news-image" style="background: var(--accent-gradient);">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="p-4">
                            <div class="text-muted-custom small mb-2">
                                <i class="fas fa-calendar me-1"></i>March 5, 2024
                            </div>
                            <h5 class="mb-3 text-light-custom">New Library Wing Opens</h5>
                            <p class="text-muted-custom">Our expanded library now features modern study spaces, maker lab, and enhanced digital resources for 21st-century learning.</p>
                            <a href="#" class="btn btn-outline-neon btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title text-white fade-in-up">Contact Us</h2>
                    <p class="section-subtitle text-white-50 fade-in-up">Get in touch with our school community</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="contact-card fade-in-up">
                        <h4 class="mb-4 text-light-custom">Visit Our Campus</h4>
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-map-marker-alt me-3 mt-1 fs-5" style="color: #8b5cf6;"></i>
                                    <div>
                                        <h6 class="mb-1 text-light-custom">Address</h6>
                                        <p class="text-muted-custom mb-0">123 Education Drive<br>Oakwood, CA 90210</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-phone me-3 mt-1 fs-5" style="color: #ec4899;"></i>
                                    <div>
                                        <h6 class="mb-1 text-light-custom">Phone</h6>
                                        <p class="text-muted-custom mb-0">(555) 123-4567</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-envelope me-3 mt-1 fs-5" style="color: #06b6d4;"></i>
                                    <div>
                                        <h6 class="mb-1 text-light-custom">Email</h6>
                                        <p class="text-muted-custom mb-0">info@oakwoodacademy.edu</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-clock me-3 mt-1 fs-5" style="color: #06ffa5;"></i>
                                    <div>
                                        <h6 class="mb-1 text-light-custom">Office Hours</h6>
                                        <p class="text-muted-custom mb-0">Monday - Friday: 8:00 AM - 4:00 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-card fade-in-up">
                        <h4 class="mb-4 text-light-custom">Send us a Message</h4>
                        <form id="contactForm">
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Subject" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="4" placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-neon w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <h4 class="text-white mb-2">
                            <i class="fas fa-graduation-cap me-2" style="color: #06ffa5;"></i>Millennium Model School
                        </h4>
                        <p class="text-muted-custom">Shaping Tomorrow's Leaders Since 2000</p>
                    </div>
                    <div class="mb-3">
                        <a href="#" class="text-muted-custom me-4 text-decoration-none">Privacy Policy</a>
                        <a href="#" class="text-muted-custom me-4 text-decoration-none">Terms of Service</a>
                        <a href="#" class="text-muted-custom text-decoration-none">Accessibility</a>
                    </div>
                    <p class="text-muted-custom mb-0">&copy; 2024 Millennium Model School. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loading animation
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loadingOverlay').style.opacity = '0';
                setTimeout(() => {
                    document.getElementById('loadingOverlay').style.display = 'none';
                }, 500);
            }, 1000);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            const navHeight = 80;
            const elementPosition = element.offsetTop - navHeight;
            
            window.scrollTo({
                top: elementPosition,
                behavior: 'smooth'
            });
        }

        // Navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                scrollToSection(targetId);
                
                // Update active nav link
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('active');
                });
                this.classList.add('active');
                
                // Close mobile menu
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getInstance(navbarCollapse).hide();
                }
            });
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in-up').forEach(el => {
            observer.observe(el);
        });

        // Active section highlighting
        window.addEventListener('scroll', function() {
            const sections = ['home', 'about', 'activities', 'programs', 'admissions', 'facilities', 'news', 'contact'];
            const navHeight = 80;
            
            sections.forEach(section => {
                const element = document.getElementById(section);
                const rect = element.getBoundingClientRect();
                
                if (rect.top <= navHeight && rect.bottom >= navHeight) {
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    
                    const activeLink = document.querySelector(`a[href="#${section}"]`);
                    if (activeLink && activeLink.classList.contains('nav-link')) {
                        activeLink.classList.add('active');
                    }
                }
            });
        });

        // Form submissions
        document.getElementById('infoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show success animation
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check me-2"></i>Sent Successfully!';
            button.style.background = 'var(--accent-gradient)';
            
            setTimeout(() => {
                alert('Thank you for your interest! We will contact you soon with more information about Millennium Model School.');
                this.reset();
                button.innerHTML = originalText;
                button.style.background = 'var(--secondary-gradient)';
            }, 2000);
        });

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check me-2"></i>Message Sent!';
            button.style.background = 'var(--accent-gradient)';
            
            setTimeout(() => {
                alert('Thank you for your message! We will get back to you within 24 hours.');
                this.reset();
                button.innerHTML = originalText;
                button.style.background = 'var(--secondary-gradient)';
            }, 2000);
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.hero-section');
            const speed = scrolled * 0.2;
            
            if (parallax) {
                parallax.style.transform = `translateY(${speed}px)`;
            }
        });

        // Add hover effects to cards
        document.querySelectorAll('.feature-card, .program-card, .news-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Dynamic particle generation
        function createParticle() {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.width = Math.random() * 6 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 20 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
            
            const colors = ['#8b5cf6', '#ec4899', '#06b6d4', '#06ffa5'];
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            
            document.querySelector('.particles').appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 25000);
        }

        // Create particles periodically
        setInterval(createParticle, 3000);
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'98c45a6f806888bb',t:'MTc2MDA4MDgwNi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
