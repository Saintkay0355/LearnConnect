<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Millennium Model School</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome 6.5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- AOS (Animate On Scroll) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/scholarship.png" type="image/x-icon">

    <style>
        :root {
            /* School Color Scheme - Matching Portal Design */
            --primary-gradient: linear-gradient(to bottom right, #1e1a3a, #3b0a57, #431c74);
            --secondary-gradient: linear-gradient(135deg, #6f42c1, #3b82f6);
            --accent-gradient: linear-gradient(135deg, #f59e0b, #10b981);
            --school-primary: #1e40af;
            --school-secondary: #6f42c1;
            --school-accent: #10b981;
            --school-gold: #f59e0b;
            --text-light: #fff;
            --text-dark: #333;
            --text-muted: #666;
            --shadow-main: 0 10px 25px rgba(0, 0, 0, 0.4);
            --border-radius: 20px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Navigation Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--school-primary) !important;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem !important;
            border-radius: 25px;
            transition: var(--transition);
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: var(--secondary-gradient);
            color: white !important;
            transform: translateY(-2px);
        }

        .btn-login {
            background: var(--secondary-gradient);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(111, 66, 193, 0.4);
            color: white;
        }

        /* Hero Section */
        .hero-section {
            height: 60vh;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content p {
            font-size: 1.3rem;
            opacity: 0.9;
        }

        /* Section Styles */
        .section {
            padding: 5rem 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--school-primary);
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Mission Vision Cards */
        .mission-vision-card {
            background: white;
            padding: 3rem 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(111, 66, 193, 0.1);
            height: 100%;
        }

        .mission-vision-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .mission-vision-card .icon {
            font-size: 3rem;
            color: var(--school-secondary);
            margin-bottom: 1.5rem;
        }

        .mission-vision-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        /* Values Grid */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .value-card {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: var(--transition);
            border-left: 4px solid var(--school-accent);
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .value-card .icon {
            font-size: 2.5rem;
            color: var(--school-accent);
            margin-bottom: 1rem;
        }

        .value-card h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        /* History Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--school-secondary);
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 3rem;
            width: 50%;
        }

        .timeline-item:nth-child(odd) {
            left: 0;
            padding-right: 3rem;
            text-align: right;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
            padding-left: 3rem;
            text-align: left;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            top: 0;
            width: 20px;
            height: 20px;
            background: var(--school-secondary);
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 0 4px var(--school-secondary);
        }

        .timeline-item:nth-child(odd)::before {
            right: -10px;
        }

        .timeline-item:nth-child(even)::before {
            left: -10px;
        }

        .timeline-content {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .timeline-year {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--school-secondary);
            margin-bottom: 0.5rem;
        }

        /* Stats Section */
        .stats-section {
            background: var(--primary-gradient);
            color: white;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--school-gold);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-section h5 {
            color: var(--school-accent);
            margin-bottom: 1rem;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: #ccc;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-section ul li a:hover {
            color: var(--school-accent);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .timeline::before {
                left: 20px;
            }

            .timeline-item {
                width: 100%;
                left: 0 !important;
                padding-left: 3rem !important;
                padding-right: 0 !important;
                text-align: left !important;
            }

            .timeline-item::before {
                left: 10px !important;
            }

            .values-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>
                <strong>Millennium Model School</strong>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="staff.php">Our Staff</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="students.php">Our Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="login.php" class="btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Portal Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content" data-aos="fade-up">
            <h1>About Our School</h1>
            <p>Excellence in Education • Shaping Tomorrow's Leaders</p>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4" data-aos="fade-right">
                    <div class="mission-vision-card">
                        <div class="icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>To provide exceptional education that nurtures intellectual curiosity, character development, and global citizenship, preparing students to excel in an ever-changing world while maintaining strong moral values and social responsibility.</p>
                    </div>
                </div>
                <div class="col-lg-6 mb-4" data-aos="fade-left">
                    <div class="mission-vision-card">
                        <div class="icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>To be a leading educational institution recognized for academic excellence, innovative teaching methods, and holistic development, creating confident, compassionate, and capable leaders who contribute positively to society.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content Section -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2 class="section-title text-start">Our Story</h2>
                    <p class="mb-4">
                        Founded in 2000, Millennium Model School began as a vision to create an educational institution that would bridge traditional values with modern learning methodologies. Over the past two decades, we have grown from a small community school to a recognized center of academic excellence.
                    </p>
                    <p class="mb-4">
                        Our commitment to holistic education has remained unwavering. We believe that true education goes beyond textbooks and examinations – it encompasses character building, critical thinking, creativity, and social responsibility.
                    </p>
                    <p class="mb-4">
                        Today, we proudly serve over 500 students with a dedicated faculty of 50+ educators, all working together to create an environment where every child can discover their potential and pursue their dreams.
                    </p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-primary mb-1">500+</h3>
                                <p class="mb-0 small">Students</p>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-primary mb-1">50+</h3>
                                <p class="mb-0 small">Faculty Members</p>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-primary mb-1">24</h3>
                                <p class="mb-0 small">Years of Excellence</p>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-primary mb-1">95%</h3>
                                <p class="mb-0 small">Success Rate</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Our Core Values</h2>
            <p class="section-subtitle">The principles that guide everything we do</p>

            <div class="values-grid">
                <div class="value-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>Striving for the highest standards in academics, character, and personal growth.</p>
                </div>
                <div class="value-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>Building character through honesty, respect, and ethical behavior in all aspects of life.</p>
                </div>
                <div class="value-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Embracing creativity and new ideas to enhance learning and personal development.</p>
                </div>
                <div class="value-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h4>Community</h4>
                    <p>Fostering a supportive environment where everyone feels valued and connected.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- History Timeline Section -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <h2 class="section-title">Our Journey</h2>
            <p class="section-subtitle">Key milestones in our educational journey</p>

            <div class="timeline">
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <div class="timeline-year">2000</div>
                        <h4>Foundation</h4>
                        <p>Millennium Model School was established with a vision to provide quality education to the community.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <div class="timeline-year">2005</div>
                        <h4>Expansion</h4>
                        <p>Added new facilities including science laboratories, computer lab, and expanded library.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <div class="timeline-year">2010</div>
                        <h4>Recognition</h4>
                        <p>Received state recognition for academic excellence and innovative teaching methods.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <div class="timeline-year">2015</div>
                        <h4>Digital Integration</h4>
                        <p>Launched comprehensive digital learning platform and smart classroom initiatives.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <div class="timeline-year">2020</div>
                        <h4>Innovation Hub</h4>
                        <p>Established innovation center and introduced STEM programs for advanced learning.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <div class="timeline-year">2024</div>
                        <h4>Modern Era</h4>
                        <p>Launched new student-lecturer communication portal and enhanced digital infrastructure.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section stats-section">
        <div class="container">
            <h2 class="section-title">Our Achievements</h2>
            <p class="section-subtitle">Numbers that reflect our commitment to excellence</p>

            <div class="row">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Happy Students</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Expert Faculty</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card">
                        <div class="stat-number">24</div>
                        <div class="stat-label">Years of Excellence</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 footer-section">
                    <h5><i class="fas fa-graduation-cap me-2"></i>Millennium Model School</h5>
                    <p>Excellence in Education • Shaping Tomorrow's Leaders</p>
                    <p>Committed to providing quality education and nurturing young minds for a brighter future.</p>
                </div>
                <div class="col-lg-2 footer-section">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="staff.php">Our Staff</a></li>
                        <li><a href="students.php">Students</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-section">
                    <h5>Academic</h5>
                    <ul>
                        <li><a href="login.php">Student Portal</a></li>
                        <li><a href="login.php">Staff Portal</a></li>
                        <li><a href="#">Admissions</a></li>
                        <li><a href="#">Curriculum</a></li>
                        <li><a href="#">Academic Calendar</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-section">
                    <h5>Contact Info</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt me-2"></i>123 Education Street, Learning City</li>
                        <li><i class="fas fa-phone me-2"></i>+1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i>info@millenniumschool.edu</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 Millennium Model School. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links">
                        <a href="#" class="me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.padding = '0.5rem 0';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.padding = '1rem 0';
            }
        });
    </script>
</body>
</html>
