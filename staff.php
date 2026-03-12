<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Staff | Millennium Model School</title>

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

        /* Staff Cards */
        .staff-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(111, 66, 193, 0.1);
            margin-bottom: 2rem;
        }

        .staff-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .staff-image {
            height: 250px;
            background: var(--secondary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            position: relative;
            overflow: hidden;
        }

        .staff-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .staff-card:hover .staff-image::before {
            transform: translateX(100%);
        }

        .staff-info {
            padding: 2rem;
            text-align: center;
        }

        .staff-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .staff-position {
            color: var(--school-secondary);
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .staff-description {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .staff-qualifications {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .staff-qualifications h6 {
            color: var(--school-primary);
            margin-bottom: 0.5rem;
        }

        .staff-contact {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .staff-contact a {
            color: var(--school-secondary);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .staff-contact a:hover {
            color: var(--school-accent);
            transform: translateY(-2px);
        }

        /* Department Sections */
        .department-header {
            background: var(--secondary-gradient);
            color: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            text-align: center;
            margin-bottom: 3rem;
        }

        .department-header h3 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Leadership Section */
        .leadership-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 2rem;
        }

        .leadership-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .leadership-content {
            padding: 3rem;
        }

        .leadership-image {
            height: 200px;
            background: var(--accent-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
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

            .staff-info {
                padding: 1.5rem;
            }

            .leadership-content {
                padding: 2rem;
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
                        <a class="nav-link active" href="staff.php">Our Staff</a>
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
            <h1>Our Dedicated Staff</h1>
            <p>Meet the passionate educators shaping young minds</p>
        </div>
    </section>

    <!-- Leadership Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">School Leadership</h2>
            <p class="section-subtitle">Our experienced leadership team guides the vision and mission of Millennium Model School</p>

            <div class="row">
                <div class="col-lg-6 mb-4" data-aos="fade-right">
                    <div class="leadership-card">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <div class="leadership-image">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="leadership-content">
                                    <h4 class="staff-name">Dr. Sarah Johnson</h4>
                                    <p class="staff-position">Principal</p>
                                    <p class="staff-description">
                                        With over 20 years in education, Dr. Johnson leads our school with vision and dedication to academic excellence.
                                    </p>
                                    <div class="staff-qualifications">
                                        <h6>Qualifications:</h6>
                                        <small>Ph.D. in Educational Leadership, M.Ed. in Curriculum Development</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4" data-aos="fade-left">
                    <div class="leadership-card">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <div class="leadership-image">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="leadership-content">
                                    <h4 class="staff-name">Mr. Michael Chen</h4>
                                    <p class="staff-position">Vice Principal</p>
                                    <p class="staff-description">
                                        Mr. Chen oversees academic programs and student affairs, ensuring a supportive learning environment.
                                    </p>
                                    <div class="staff-qualifications">
                                        <h6>Qualifications:</h6>
                                        <small>M.Ed. in Educational Administration, B.A. in Mathematics</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Staff Section -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <!-- Mathematics Department -->
            <div class="department-header" data-aos="fade-up">
                <h3><i class="fas fa-calculator me-2"></i>Mathematics Department</h3>
                <p>Building strong foundations in mathematical thinking and problem-solving</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Dr. Emily Rodriguez</h4>
                            <p class="staff-position">Head of Mathematics</p>
                            <p class="staff-description">
                                Specializes in advanced mathematics and has published research in mathematical education.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>Ph.D. in Mathematics, M.S. in Applied Mathematics</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:e.rodriguez@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Mr. David Kim</h4>
                            <p class="staff-position">Mathematics Teacher</p>
                            <p class="staff-description">
                                Passionate about making mathematics accessible and engaging for all students.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.Ed. in Mathematics Education, B.S. in Mathematics</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:d.kim@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Ms. Lisa Thompson</h4>
                            <p class="staff-position">Mathematics Teacher</p>
                            <p class="staff-description">
                                Expert in differentiated instruction and supporting students with diverse learning needs.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.A. in Teaching, B.S. in Mathematics</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:l.thompson@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Science Department -->
    <section class="section">
        <div class="container">
            <div class="department-header" data-aos="fade-up">
                <h3><i class="fas fa-flask me-2"></i>Science Department</h3>
                <p>Inspiring scientific inquiry and discovery through hands-on learning</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Dr. James Wilson</h4>
                            <p class="staff-position">Head of Science</p>
                            <p class="staff-description">
                                Leading researcher in environmental science with a passion for sustainable education.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>Ph.D. in Environmental Science, M.S. in Biology</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:j.wilson@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Ms. Rachel Green</h4>
                            <p class="staff-position">Chemistry Teacher</p>
                            <p class="staff-description">
                                Makes chemistry come alive through innovative experiments and real-world applications.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.S. in Chemistry, B.S. in Chemical Engineering</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:r.green@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Mr. Alex Martinez</h4>
                            <p class="staff-position">Physics Teacher</p>
                            <p class="staff-description">
                                Brings complex physics concepts to life through interactive demonstrations and technology.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.Ed. in Physics Education, B.S. in Physics</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:a.martinez@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Languages & Arts Department -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="department-header" data-aos="fade-up">
                <h3><i class="fas fa-book me-2"></i>Languages & Arts Department</h3>
                <p>Fostering creativity, communication, and cultural understanding</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Ms. Catherine Brown</h4>
                            <p class="staff-position">English Literature Teacher</p>
                            <p class="staff-description">
                                Inspiring students to discover the power of literature and develop strong writing skills.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.A. in English Literature, B.A. in Creative Writing</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:c.brown@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Mr. Pierre Dubois</h4>
                            <p class="staff-position">French Teacher</p>
                            <p class="staff-description">
                                Native French speaker bringing authentic language learning and cultural immersion.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.A. in French Literature, DELF Certification</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:p.dubois@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="staff-card">
                        <div class="staff-image">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="staff-info">
                            <h4 class="staff-name">Ms. Maria Gonzalez</h4>
                            <p class="staff-position">Art Teacher</p>
                            <p class="staff-description">
                                Nurturing artistic expression and creativity through various mediums and techniques.
                            </p>
                            <div class="staff-qualifications">
                                <h6>Qualifications:</h6>
                                <small>M.F.A. in Fine Arts, B.A. in Art Education</small>
                            </div>
                            <div class="staff-contact">
                                <a href="mailto:m.gonzalez@millenniumschool.edu"><i class="fas fa-envelope"></i></a>
                                <a href="#"><i class="fas fa-phone"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Staff Section -->
    <section class="section">
        <div class="container">
            <div class="department-header" data-aos="fade-up">
                <h3><i class="fas fa-hands-helping me-2"></i>Support Staff</h3>
                <p>Dedicated professionals ensuring a safe and supportive learning environment</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-center">
                        <div class="staff-image mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 50%;">
                            <i class="fas fa-user-nurse"></i>
                        </div>
                        <h5>Ms. Jennifer Adams</h5>
                        <p class="text-muted">School Nurse</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-center">
                        <div class="staff-image mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 50%;">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <h5>Mr. Robert Taylor</h5>
                        <p class="text-muted">IT Coordinator</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-center">
                        <div class="staff-image mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 50%;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h5>Ms. Linda Davis</h5>
                        <p class="text-muted">Counselor</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-center">
                        <div class="staff-image mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 50%;">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h5>Mr. Kevin White</h5>
                        <p class="text-muted">Librarian</p>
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

        // Staff card hover effects
        document.querySelectorAll('.staff-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>
