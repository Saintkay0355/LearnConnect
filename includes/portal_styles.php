<!-- Bootstrap 5.3 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<!-- Font Awesome 6.5 CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- AOS (Animate On Scroll) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

<!-- Custom CSS -->
<style>
    :root {
        --primary: #1E40AF;
        --accent: #8B5CF6;
        --success: #10B981;
        --warning: #F59E0B;
        --danger: #EF4444;
        --light: #F8FAFC;
        --dark: #1F2937;
        --background: #111827;
        --white: #FFFFFF;
        --text-muted: #9CA3AF;
        --font-primary: 'Inter', sans-serif;
        --font-secondary: 'Poppins', sans-serif;

        /* Gradients for better visibility */
        --primary-gradient: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
        --staff-gradient: linear-gradient(135deg, #8B5CF6 0%, #6366F1 100%);
        --success-gradient: linear-gradient(135deg, #10B981 0%, #059669 100%);
        --warning-gradient: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        --danger-gradient: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);

        /* Status colors for assignments */
        --pending-color: #F59E0B;
        --graded-color: #10B981;
        --overdue-color: #EF4444;

        /* Deep badge colors */
        --badge-staff: #7C3AED;
        --badge-student: #2563EB;
        --badge-new: #DC2626;
        --badge-unread: #EA580C;
        --badge-online: #059669;
        --badge-faculty: #9333EA;
    }

    body {
        font-family: var(--font-primary);
        background-color: var(--background);
        color: var(--light);
        line-height: 1.6;
    }

    /* Navbar */
    .navbar {
        background: var(--dark);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
        padding: 1.5rem 0;
    }

    .navbar-brand {
        font-family: var(--font-secondary);
        font-size: 2rem;
        font-weight: 700;
        color: var(--white);
        transition: color 0.3s ease, transform 0.3s ease;
    }

    .navbar-brand:hover {
        color: var(--accent);
        transform: scale(1.05);
    }

    .nav-link {
        font-family: var(--font-secondary);
        font-size: 1.1rem;
        font-weight: 500;
        color: var(--white);
        padding: 0.75rem 1.5rem;
        position: relative;
        transition: all 0.3s ease;
        display: flex !important;
        align-items: center !important;
    }

    /* Fix navbar icons to be inline with text */
    .navbar .nav-link i {
        font-size: 1rem !important;
        margin-right: 0.5rem !important;
        vertical-align: middle !important;
        display: inline !important;
    }

    .navbar-brand i {
        font-size: 1.5rem !important;
        margin-right: 0.5rem !important;
        vertical-align: middle !important;
    }

    .nav-link:hover, .nav-link.active {
        color: var(--accent);
        transform: translateY(-2px);
    }

    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 4px;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(90deg, var(--primary), var(--accent));
        transition: width 0.3s ease;
    }

    .nav-link:hover::after, .nav-link.active::after {
        width: 80%;
    }

    .dropdown-menu {
        background: var(--dark);
        border: none;
        border-radius: 1rem;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        padding: 1rem 0;
        min-width: 240px;
    }

    .dropdown-item {
        font-size: 1.1rem;
        color: var(--white);
        padding: 0.75rem 2rem;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: var(--accent);
        color: var(--white);
        padding-left: 2.5rem;
    }

    /* Header */
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        color: var(--white);
        padding: 2.5rem 0;
        border-radius: 0 0 2rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"%3E%3Cpath fill="%23ffffff" fill-opacity="0.2" d="M0,192L48,181.3C96,171,192,149,288,144C384,139,480,149,576,176C672,203,768,245,864,245.3C960,245,1056,203,1152,176C1248,149,1344,139,1392,133.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"%3E%3C/path%3E%3C/svg%3E') no-repeat bottom;
        opacity: 0.25;
    }

    .dashboard-title {
        font-family: var(--font-secondary);
        font-size: 3.25rem;
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .dashboard-subtitle {
        font-size: 1.3rem;
        font-weight: 400;
        opacity: 0.9;
    }

    /* Stats Cards */
    .stats-card {
        background: var(--white);
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stats-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
    }

    .stats-icon {
        width: 4.5rem;
        height: 4.5rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.25rem;
        margin-bottom: 1.5rem;
        transition: transform 0.4s ease, box-shadow 0.3s ease;
    }

    .stats-card:hover .stats-icon {
        transform: scale(1.1);
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    }

    .stats-number {
        font-family: var(--font-secondary);
        font-size: 3rem;
        font-weight: 700;
        color: var(--dark);
    }

    .stats-label {
        font-size: 1rem;
        font-weight: 500;
        color: #000000;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    /* Cards */
    .card {
        background: var(--white);
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .card-header {
        background: var(--white);
        border-bottom: none;
        padding: 1.75rem;
        font-family: var(--font-secondary);
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--dark);
    }

    .list-group-item {
        background: var(--white);
        border: none;
        padding: 1.5rem 1.75rem;
        color: var(--dark);
        transition: all 0.3s ease;
    }

    .list-group-item:hover {
        background: var(--light);
        cursor: pointer;
    }

    /* Buttons */
    .btn {
        border-radius: 0.75rem;
        font-family: var(--font-secondary);
        font-weight: 500;
        padding: 0.85rem 1.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    .btn-outline-primary {
        border-color: var(--accent);
        color: var(--accent);
    }

    .btn-outline-primary:hover {
        background: var(--accent);
        color: var(--white);
    }

    .btn-outline-success:hover {
        background: var(--success);
        color: var(--white);
    }

    .btn-outline-warning:hover {
        background: var(--warning);
        color: var(--white);
    }

    .btn-outline-info:hover {
        background: var(--primary);
        color: var(--white);
    }

    /* Badges */
    .badge {
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    /* Empty States */
    .empty-state {
        padding: 3rem;
        text-align: center;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.6;
    }

    /* Animations */
    [data-aos] {
        transition-duration: 800ms;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--background);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--accent);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--primary);
    }

    /* Navbar Profile Picture Styling */
    .navbar-profile-container {
        position: relative;
        display: inline-block;
    }

    .navbar-profile-pic {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .navbar-profile-pic:hover {
        border-color: var(--accent);
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .navbar-profile-placeholder {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 600;
        border: 2px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .navbar-profile-placeholder:hover {
        border-color: var(--accent);
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* Online status indicator */
    .online-indicator {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 12px;
        height: 12px;
        background: #10B981;
        border: 2px solid white;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    /* Enhanced dropdown styling */
    .nav-link.dropdown-toggle {
        border-radius: 25px;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }

    .nav-link.dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-1px);
    }

    /* Profile picture animation */
    @keyframes profile-update {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .profile-updated {
        animation: profile-update 0.6s ease-in-out;
    }

    /* Enhanced Badge Styling */
    .badge {
        font-weight: 600;
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    /* Role badges with deep colors */
    .role-badge {
        padding: 0.3rem 0.7rem;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .role-staff {
        background: linear-gradient(135deg, var(--badge-staff), #6D28D9) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .role-student {
        background: linear-gradient(135deg, var(--badge-student), #1D4ED8) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .role-faculty {
        background: linear-gradient(135deg, var(--badge-faculty), #7C2D12) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Status badges */
    .badge.bg-danger {
        background: linear-gradient(135deg, var(--badge-new), #B91C1C) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, var(--badge-unread), #D97706) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .badge.bg-success {
        background: linear-gradient(135deg, var(--badge-online), #047857) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .badge.bg-primary {
        background: linear-gradient(135deg, var(--badge-student), #1D4ED8) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .badge.bg-info {
        background: linear-gradient(135deg, #0EA5E9, #0284C7) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Navbar badges */
    .navbar .badge {
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
        border-radius: 10px;
        font-weight: 700;
        animation: pulse-badge 2s infinite;
        min-width: 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .navbar .badge.bg-danger {
        background: linear-gradient(135deg, #DC2626, #991B1B) !important;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    @keyframes pulse-badge {
        0%, 100% {
            transform: scale(1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        50% {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.5);
        }
    }

    /* Message badges */
    .message-item .badge {
        font-size: 0.65rem;
        padding: 0.25rem 0.6rem;
        border-radius: 8px;
    }

    /* Forum badges */
    .forum-message .role-badge {
        background: linear-gradient(135deg, var(--badge-faculty), #7C2D12) !important;
        color: white !important;
        font-size: 0.65rem;
        padding: 0.2rem 0.5rem;
        border-radius: 10px;
    }

    /* Online status badges */
    .online-count .text-success {
        color: var(--badge-online) !important;
        font-weight: 700;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    /* Chat message badges */
    .chat-message .badge {
        font-size: 0.6rem;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Tab badges */
    .nav-tabs .badge {
        font-size: 0.65rem;
        padding: 0.2rem 0.5rem;
        border-radius: 8px;
        font-weight: 700;
        margin-left: 0.3rem;
    }

    /* Special glow effect for important badges */
    .badge.glow {
        animation: badge-glow 2s ease-in-out infinite alternate;
    }

    @keyframes badge-glow {
        from {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }
        to {
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }
    }

    /* Unread message styling */
    .message-item.unread .badge {
        animation: badge-glow 2s ease-in-out infinite alternate;
    }
</style>
