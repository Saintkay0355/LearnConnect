<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Millennium Model School</title>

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

        /* Gallery Filter */
        .gallery-filter {
            text-align: center;
            margin-bottom: 3rem;
        }

        .filter-btn {
            background: transparent;
            border: 2px solid var(--school-secondary);
            color: var(--school-secondary);
            padding: 0.5rem 1.5rem;
            margin: 0.25rem;
            border-radius: 25px;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--school-secondary);
            color: white;
            transform: translateY(-2px);
        }

        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .gallery-item {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(111, 66, 193, 0.2);
        }

        .gallery-image {
            height: 250px;
            background: var(--secondary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }

        .gallery-image::before {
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

        .gallery-item:hover .gallery-image::before {
            transform: translateX(100%);
        }

        .gallery-content {
            padding: 1.5rem;
        }

        .gallery-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .gallery-description {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .gallery-category {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.9);
            color: var(--school-secondary);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: var(--border-radius);
            border: none;
        }

        .modal-header {
            background: var(--secondary-gradient);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-image {
            width: 100%;
            height: 400px;
            background: var(--accent-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            margin-bottom: 1rem;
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

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .section {
                padding: 3rem 0;
            }

            .filter-btn {
                display: block;
                width: 100%;
                margin: 0.5rem 0;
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
                        <a class="nav-link" href="students.php">Our Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="gallery.php">Gallery</a>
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
            <h1>School Gallery</h1>
            <p>Capturing moments, memories, and milestones</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Explore Our Campus Life</h2>
            <p class="section-subtitle">Discover the vibrant life at Millennium Model School through our photo gallery</p>

            <!-- Gallery Filter -->
            <div class="gallery-filter" data-aos="fade-up">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="facilities">Facilities</button>
                <button class="filter-btn" data-filter="events">Events</button>
                <button class="filter-btn" data-filter="sports">Sports</button>
                <button class="filter-btn" data-filter="academics">Academics</button>
                <button class="filter-btn" data-filter="arts">Arts</button>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid" id="galleryGrid">
                <!-- Facilities -->
                <div class="gallery-item" data-category="facilities" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-image">
                        <i class="fas fa-building"></i>
                        <div class="gallery-category">Facilities</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Main Campus Building</h4>
                        <p class="gallery-description">Our state-of-the-art main building houses modern classrooms, administrative offices, and student facilities.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="facilities" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-image">
                        <i class="fas fa-flask"></i>
                        <div class="gallery-category">Facilities</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Science Laboratory</h4>
                        <p class="gallery-description">Fully equipped science labs for chemistry, physics, and biology experiments and research.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="facilities" data-aos="fade-up" data-aos-delay="300">
                    <div class="gallery-image">
                        <i class="fas fa-book"></i>
                        <div class="gallery-category">Facilities</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Library & Resource Center</h4>
                        <p class="gallery-description">Extensive collection of books, digital resources, and quiet study spaces for students.</p>
                    </div>
                </div>

                <!-- Events -->
                <div class="gallery-item" data-category="events" data-aos="fade-up" data-aos-delay="400">
                    <div class="gallery-image">
                        <i class="fas fa-graduation-cap"></i>
                        <div class="gallery-category">Events</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Graduation Ceremony 2024</h4>
                        <p class="gallery-description">Celebrating the achievements of our graduating class with families and faculty.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="events" data-aos="fade-up" data-aos-delay="500">
                    <div class="gallery-image">
                        <i class="fas fa-microscope"></i>
                        <div class="gallery-category">Events</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Annual Science Fair</h4>
                        <p class="gallery-description">Students showcase innovative projects and scientific discoveries to the community.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="events" data-aos="fade-up" data-aos-delay="600">
                    <div class="gallery-image">
                        <i class="fas fa-calendar-alt"></i>
                        <div class="gallery-category">Events</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Cultural Festival</h4>
                        <p class="gallery-description">Annual celebration of diversity featuring performances, food, and cultural exhibitions.</p>
                    </div>
                </div>

                <!-- Sports -->
                <div class="gallery-item" data-category="sports" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-image">
                        <i class="fas fa-basketball-ball"></i>
                        <div class="gallery-category">Sports</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Basketball Championship</h4>
                        <p class="gallery-description">Our varsity basketball team competing in the regional championship finals.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="sports" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-image">
                        <i class="fas fa-running"></i>
                        <div class="gallery-category">Sports</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Track & Field Day</h4>
                        <p class="gallery-description">Annual athletics competition showcasing student talent in various track and field events.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="sports" data-aos="fade-up" data-aos-delay="300">
                    <div class="gallery-image">
                        <i class="fas fa-swimmer"></i>
                        <div class="gallery-category">Sports</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Swimming Competition</h4>
                        <p class="gallery-description">Inter-school swimming meet at our Olympic-standard swimming facility.</p>
                    </div>
                </div>

                <!-- Academics -->
                <div class="gallery-item" data-category="academics" data-aos="fade-up" data-aos-delay="400">
                    <div class="gallery-image">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <div class="gallery-category">Academics</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Interactive Classroom</h4>
                        <p class="gallery-description">Modern classrooms equipped with smart boards and interactive learning technology.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="academics" data-aos="fade-up" data-aos-delay="500">
                    <div class="gallery-image">
                        <i class="fas fa-laptop"></i>
                        <div class="gallery-category">Academics</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Computer Lab</h4>
                        <p class="gallery-description">State-of-the-art computer laboratory for programming, design, and digital literacy courses.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="academics" data-aos="fade-up" data-aos-delay="600">
                    <div class="gallery-image">
                        <i class="fas fa-users"></i>
                        <div class="gallery-category">Academics</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Group Study Session</h4>
                        <p class="gallery-description">Collaborative learning spaces where students work together on projects and assignments.</p>
                    </div>
                </div>

                <!-- Arts -->
                <div class="gallery-item" data-category="arts" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-image">
                        <i class="fas fa-palette"></i>
                        <div class="gallery-category">Arts</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Art Exhibition</h4>
                        <p class="gallery-description">Student artwork displayed in our annual art exhibition showcasing creative talents.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="arts" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-image">
                        <i class="fas fa-music"></i>
                        <div class="gallery-category">Arts</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">School Orchestra</h4>
                        <p class="gallery-description">Our talented student orchestra performing at the annual spring concert.</p>
                    </div>
                </div>

                <div class="gallery-item" data-category="arts" data-aos="fade-up" data-aos-delay="300">
                    <div class="gallery-image">
                        <i class="fas fa-theater-masks"></i>
                        <div class="gallery-category">Arts</div>
                    </div>
                    <div class="gallery-content">
                        <h4 class="gallery-title">Drama Production</h4>
                        <p class="gallery-description">Students performing in our annual drama production on the school's main stage.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="galleryModalLabel">Gallery Image</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-image" id="modalImage">
                        <i class="fas fa-image"></i>
                    </div>
                    <h4 id="modalTitle">Image Title</h4>
                    <p id="modalDescription">Image description will appear here.</p>
                </div>
            </div>
        </div>
    </div>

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

        // Gallery filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                galleryItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                        item.style.animation = 'fadeIn 0.5s ease-in-out';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Gallery item click functionality
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const title = item.querySelector('.gallery-title').textContent;
                const description = item.querySelector('.gallery-description').textContent;
                const category = item.getAttribute('data-category');

                // Update modal content
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modalDescription').textContent = description;

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
                modal.show();
            });
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
