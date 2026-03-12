<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Students | Millennium Model School</title>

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

        /* Achievement Cards */
        .achievement-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 2.5rem 2rem;
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(111, 66, 193, 0.1);
            margin-bottom: 2rem;
        }

        .achievement-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .achievement-icon {
            font-size: 3rem;
            color: var(--school-gold);
            margin-bottom: 1.5rem;
        }

        .achievement-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .achievement-desc {
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Testimonial Cards */
        .testimonial-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: var(--transition);
            position: relative;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -10px;
            left: 20px;
            font-size: 4rem;
            color: var(--school-secondary);
            opacity: 0.3;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--secondary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .testimonial-info h5 {
            margin-bottom: 0.2rem;
            color: var(--text-dark);
        }

        .testimonial-info small {
            color: var(--text-muted);
        }

        /* Student Life Grid */
        .student-life-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .student-life-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: var(--transition);
        }

        .student-life-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .student-life-image {
            height: 200px;
            background: var(--accent-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .student-life-content {
            padding: 2rem;
        }

        .student-life-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .student-life-desc {
            color: var(--text-muted);
            line-height: 1.6;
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

            .student-life-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .section {
                padding: 3rem 0;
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
                        <a class="nav-link" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="staff.php">Our Staff</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="students.php">Our Students</a>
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
            <h1>Our Amazing Students</h1>
            <p>Celebrating achievements, dreams, and bright futures</p>
        </div>
    </section>

    <!-- Student Achievements Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Student Achievements</h2>
            <p class="section-subtitle">Our students consistently excel in academics, sports, arts, and community service</p>

            <div class="row">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4 class="achievement-title">Academic Excellence</h4>
                        <p class="achievement-desc">
                            95% of our students achieve above-average grades, with many receiving scholarships to top universities.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <h4 class="achievement-title">Sports Champions</h4>
                        <p class="achievement-desc">
                            Our athletic teams have won 15 regional championships and 3 state titles in the past five years.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <h4 class="achievement-title">Creative Arts</h4>
                        <p class="achievement-desc">
                            Students have won numerous art competitions and performed in prestigious venues across the region.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h4 class="achievement-title">Science Fair Winners</h4>
                        <p class="achievement-desc">
                            Multiple students have advanced to national science fairs with innovative research projects.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4 class="achievement-title">Community Service</h4>
                        <p class="achievement-desc">
                            Students contribute over 2,000 hours annually to community service and volunteer work.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="achievement-card">
                        <div class="achievement-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h4 class="achievement-title">Global Recognition</h4>
                        <p class="achievement-desc">
                            Students participate in international exchanges and Model UN conferences worldwide.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Testimonials Section -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <h2 class="section-title">What Our Students Say</h2>
            <p class="section-subtitle">Hear from our current students and recent graduates about their experiences</p>

            <div class="row">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="testimonial-card">
                        <p class="testimonial-text">
                            "Millennium Model School has given me the confidence to pursue my dreams. The teachers here don't just teach subjects; they inspire us to think critically and creatively. I'm now studying at MIT, and I owe it all to the foundation I built here."
                        </p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">AS</div>
                            <div class="testimonial-info">
                                <h5>Alex Smith</h5>
                                <small>Class of 2023, MIT Student</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="testimonial-card">
                        <p class="testimonial-text">
                            "The supportive environment at Millennium helped me discover my passion for environmental science. The hands-on projects and research opportunities prepared me for university and beyond. I'm grateful for the mentorship I received here."
                        </p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">MJ</div>
                            <div class="testimonial-info">
                                <h5>Maria Johnson</h5>
                                <small>Class of 2022, Stanford University</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="testimonial-card">
                        <p class="testimonial-text">
                            "Being part of the robotics team at Millennium was life-changing. We competed nationally and I learned so much about teamwork, problem-solving, and innovation. The school's emphasis on STEM education is truly exceptional."
                        </p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">DL</div>
                            <div class="testimonial-info">
                                <h5>David Lee</h5>
                                <small>Current Student, Grade 12</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="testimonial-card">
                        <p class="testimonial-text">
                            "The arts program here is incredible! I've had the opportunity to showcase my artwork in galleries and perform in professional theaters. The teachers believe in us and push us to reach our full potential."
                        </p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">SB</div>
                            <div class="testimonial-info">
                                <h5>Sarah Brown</h5>
                                <small>Current Student, Grade 11</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Life Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Student Life</h2>
            <p class="section-subtitle">Discover the vibrant campus life and diverse opportunities available to our students</p>

            <div class="student-life-grid">
                <div class="student-life-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="student-life-image">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="student-life-content">
                        <h4 class="student-life-title">Student Clubs & Organizations</h4>
                        <p class="student-life-desc">
                            Over 25 active clubs including debate society, robotics team, environmental club, drama society, and student government.
                        </p>
                    </div>
                </div>
                <div class="student-life-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="student-life-image">
                        <i class="fas fa-running"></i>
                    </div>
                    <div class="student-life-content">
                        <h4 class="student-life-title">Sports & Athletics</h4>
                        <p class="student-life-desc">
                            Comprehensive sports program including basketball, soccer, tennis, swimming, track and field, and more.
                        </p>
                    </div>
                </div>
                <div class="student-life-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="student-life-image">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="student-life-content">
                        <h4 class="student-life-title">Arts & Culture</h4>
                        <p class="student-life-desc">
                            Rich cultural programs including choir, orchestra, theater productions, art exhibitions, and cultural festivals.
                        </p>
                    </div>
                </div>
                <div class="student-life-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="student-life-image">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <div class="student-life-content">
                        <h4 class="student-life-title">Technology & Innovation</h4>
                        <p class="student-life-desc">
                            State-of-the-art computer labs, coding clubs, 3D printing, and digital media production facilities.
                        </p>
                    </div>
                </div>
                <div class="student-life-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="student-life-image">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="student-life-content">
                        <h4 class="student-life-title">Academic Support</h4>
                        <p class="student-life-desc">
                            Tutoring programs, study groups, college counseling, and academic mentorship to ensure every student succeeds.
                        </p>
                    </div>
                </div>
                <div class="student-life-card" data-aos="fade-up" data-aos-delay="600">
                    <div class="student-life-image">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <div class="student-life-content">
                        <h4 class="student-life-title">Community Service</h4>
                        <p class="student-life-desc">
                            Regular volunteer opportunities, community outreach programs, and partnerships with local organizations.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Statistics Section -->
    <section class="section stats-section">
        <div class="container">
            <h2 class="section-title">Student Success by the Numbers</h2>
            <p class="section-subtitle">Our commitment to excellence reflected in student outcomes</p>

            <div class="row">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Graduation Rate</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="stat-number">85%</div>
                        <div class="stat-label">College Acceptance</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card">
                        <div class="stat-number">25+</div>
                        <div class="stat-label">Student Clubs</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card">
                        <div class="stat-number">2000+</div>
                        <div class="stat-label">Service Hours Annually</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="section">
        <div class="container text-center">
            <h2 class="section-title">Join Our Community</h2>
            <p class="section-subtitle">Ready to become part of the Millennium Model School family?</p>

            <div class="row">
                <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="100">
                    <a href="contact.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-info-circle me-2"></i>Learn More
                    </a>
                </div>
                <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="200">
                    <a href="contact.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-calendar me-2"></i>Schedule Visit
                    </a>
                </div>
                <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="300">
                    <a href="login.php" class="btn btn-success btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Student Portal
                    </a>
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

        // Achievement cards animation
        document.querySelectorAll('.achievement-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-15px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>
