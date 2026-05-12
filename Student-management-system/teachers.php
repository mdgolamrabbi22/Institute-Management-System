<?php include_once 'includes/db.php'; ?>

<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers Details - Barishal Polytechnic Institute</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Variables for Day Mode */
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #1e40af;
            --accent-color: #f59e0b;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-light: #9ca3af;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-card: #ffffff;
            --bg-accent: #f0f9ff;
            --border-color: #e5e7eb;
            --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-medium: 0 10px 25px rgba(0, 0, 0, 0.1);
            --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.15);
            --gradient-primary: linear-gradient(135deg, #3b82f6, #1e40af);
            --gradient-accent: linear-gradient(135deg, #f59e0b, #d97706);
        }

        /* CSS Variables for Night Mode */
        .night-mode {
            --primary-color: #60a5fa;
            --secondary-color: #93c5fd;
            --accent-color: #fbbf24;
            --text-primary: #f9fafb;
            --text-secondary: #d1d5db;
            --text-light: #9ca3af;
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-card: #1e293b;
            --bg-accent: #1e3a8a;
            --border-color: #374151;
            --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.3);
            --shadow-medium: 0 10px 25px rgba(0, 0, 0, 0.4);
            --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.5);
            --gradient-primary: linear-gradient(135deg, #1e3a8a, #1e40af);
            --gradient-accent: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            cursor: none;
            transition: all 0.5s ease;
        }

        /* Custom cursor */
        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary-color);
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.2s ease, background 0.3s ease;
            mix-blend-mode: difference;
        }

        .cursor-follower {
            position: fixed;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--primary-color);
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.4s ease, border-color 0.3s ease;
            mix-blend-mode: difference;
        }

        /* Day/Night toggle */
        .theme-toggle-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1000;
        }

        .theme-toggle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-medium);
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
        }

        .theme-toggle:hover {
            transform: scale(1.1) rotate(15deg);
        }

        .theme-toggle:active {
            transform: scale(0.95);
        }

        .theme-toggle i {
            font-size: 1.5rem;
            color: white;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: absolute;
        }

        .sun {
            opacity: 1;
            transform: translateY(0) rotate(0);
        }

        .moon {
            opacity: 0;
            transform: translateY(30px) rotate(90deg);
        }

        .night-mode .sun {
            opacity: 0;
            transform: translateY(-30px) rotate(-90deg);
        }

        .night-mode .moon {
            opacity: 1;
            transform: translateY(0) rotate(0);
        }

        /* Header with Animation */
        .header-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url("Images/Hero.jpg") no-repeat center center;
            background-size: cover;
            position: relative;
            overflow: hidden;
        }

        .night-mode .header-hero {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(30, 41, 59, 0.8)), url("Images/Hero.jpg") no-repeat center center;
            background-size: cover;
        }

        .header-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(59, 130, 246, 0.3), transparent 70%);
            animation: pulse-glow 8s ease-in-out infinite;
        }

        .night-mode .header-hero::before {
            background: radial-gradient(circle at 70% 50%, rgba(96, 165, 250, 0.4), transparent 70%);
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .floating-text {
            animation: float 6s ease-in-out infinite;
        }

        /* Navigation - Day Style */
        nav {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        /* Navigation - Night Style */
        .night-mode nav {
            background: rgba(15, 23, 42, 0.9);
            border-bottom: 1px solid var(--border-color);
        }

        .dropdown-menu {
            display: none;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid var(--border-color);
        }

        .night-mode .dropdown-menu {
            background: rgba(15, 23, 42, 0.95);
        }

        .dropdown-menu.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        /* Mobile menu */
        .mobile-menu-container {
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid var(--border-color);
        }

        .night-mode .mobile-menu-container {
            background: rgba(15, 23, 42, 0.95);
        }

        .mobile-menu-container.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        /* Teacher Cards - Day Style */
        .teacher-card {
            cursor: pointer;
            background: var(--bg-card);
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            position: relative;
            border: 1px solid var(--border-color);
        }

        /* Teacher Cards - Night Style */
        .night-mode .teacher-card {
            background: var(--bg-card);
            box-shadow: var(--shadow-medium);
            border: 1px solid var(--border-color);
        }

        .teacher-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .teacher-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-heavy);
        }

        .teacher-card:hover::before {
            transform: scaleX(1);
        }

        .teacher-image-container {
            position: relative;
            overflow: hidden;
        }

        .teacher-image-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40%;
            background: linear-gradient(to top, var(--bg-card), transparent);
        }

        .teacher-image {
            transition: transform 0.5s ease;
        }

        .teacher-card:hover .teacher-image {
            transform: scale(1.05);
        }

        /* Section styling - Day Style */
        .section-card {
            background: var(--bg-card);
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }

        /* Section styling - Night Style */
        .night-mode .section-card {
            background: var(--bg-card);
            box-shadow: var(--shadow-medium);
            border: 1px solid var(--border-color);
        }

        .section-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-heavy);
        }

        .section-icon {
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .section-icon:hover {
            transform: scale(1.2) rotate(10deg);
        }

        /* Department cards - Day Style */
        .department-card {
            background: var(--bg-accent);
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            position: relative;
            border: 1px solid var(--border-color);
        }

        /* Department cards - Night Style */
        .night-mode .department-card {
            background: var(--bg-accent);
            box-shadow: var(--shadow-medium);
            border: 1px solid var(--border-color);
        }

        .department-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .department-card:hover::before {
            opacity: 0.1;
        }

        .department-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-heavy);
        }

        /* Stats counter */
        .stats-counter {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .night-mode .stats-counter {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes pulse-glow {
            0% { opacity: 0.5; }
            50% { opacity: 0.8; }
            100% { opacity: 0.5; }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes typewriter {
            from { width: 0; }
            to { width: 100%; }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        .pulse {
            animation: pulse-glow 4s ease-in-out infinite;
        }

        .slide-in {
            animation: slideIn 1s ease-out;
        }

        .typewriter {
            overflow: hidden;
            border-right: 2px solid var(--primary-color);
            white-space: nowrap;
            animation: typewriter 3s steps(40, end);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }

        /* Modal */
        .modal-content {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: var(--shadow-heavy);
            background: var(--bg-card);
            color: var(--text-primary);
        }

        .modal-header {
            background: var(--gradient-primary);
            border: none;
        }

        /* Text Styling - Ensuring Readability */
        .text-day-primary {
            color: #1f2937;
        }

        .text-day-secondary {
            color: #6b7280;
        }

        .night-mode .text-day-primary,
        .night-mode .text-day-secondary {
            color: #f9fafb;
        }

        .text-night-primary {
            color: #f9fafb;
        }

        .text-night-secondary {
            color: #d1d5db;
        }

        .night-mode .text-night-primary,
        .night-mode .text-night-secondary {
            color: #f9fafb;
        }

        /* Ensure all text is readable in both modes */
        .readable-text {
            color: var(--text-primary);
        }

        .readable-text-light {
            color: var(--text-secondary);
        }

        /* Banner Animation Elements */
        .banner-particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .banner-particle:nth-child(1) {
            width: 20px;
            height: 20px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .banner-particle:nth-child(2) {
            width: 30px;
            height: 30px;
            top: 60%;
            left: 80%;
            animation-delay: 1s;
        }

        .banner-particle:nth-child(3) {
            width: 15px;
            height: 15px;
            top: 80%;
            left: 20%;
            animation-delay: 2s;
        }

        .banner-particle:nth-child(4) {
            width: 25px;
            height: 25px;
            top: 40%;
            left: 70%;
            animation-delay: 3s;
        }

        .night-mode .banner-particle {
            background: rgba(96, 165, 250, 0.2);
        }
    </style>
</head>

<body class="text-day-primary">

    <!-- Custom cursor elements -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Day/Night Toggle Button -->
    <div class="theme-toggle-container">
        <div class="theme-toggle">
            <i class="fas fa-sun sun"></i>
            <i class="fas fa-moon moon"></i>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 shadow-lg py-[10px] px-[10px] md:px-8 flex justify-between items-center">

         <!-- Logo -->
        <a href="index.php" class="flex items-center space-x-2 cursor-pointer">
            <img src="Images/Logo.png" alt="BPI Logo" class="h-12 w-12">
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-6">
            <a href="index.php" class="text-day-secondary font-bold hover:text-blue-600 transition">Home</a>
            <a href="about.php" class="text-day-secondary font-bold hover:text-blue-600 transition">About</a>
            <a href="academic.php" class="text-day-secondary font-bold hover:text-blue-600 transition">Academic</a>
            <a href="department.php" class="text-day-secondary font-bold hover:text-blue-600 transition">Departments</a>
            <a href="teachers.php" class="font-bold text-blue-600">Teachers</a>
            <a href="students.php" class="text-day-secondary font-bold hover:text-blue-600 transition">Students</a>
            <a href="notice.php" class="text-day-secondary font-bold hover:text-blue-600 transition">Notice</a>
        </div>

        <!-- Right Section -->
        <div class="flex items-center space-x-4 relative">
            <!-- Desktop Login -->
            <button id="logoButton"
                class="hidden md:flex items-center space-x-2 text-day-secondary hover:text-blue-600 focus:outline-none">
                <span class="font-bold">Login</span>
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-600 text-white">
                    <i class="fas fa-user"></i>
                </div>
            </button>

            <!-- Mobile Menu Button -->
            <button id="menuButton" class="md:hidden text-day-secondary hover:text-blue-600 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>

            <!-- Dropdown Menu -->
            <div id="loginDropdown"
                class="dropdown-menu absolute top-full right-0 mt-3 w-48 rounded-lg shadow-xl py-2 z-50">
                <a href="student-login.php"
                    class="block px-4 py-2 text-day-secondary font-bold hover:bg-gray-100 text-center">Student Login</a>
                <a href="teacher-login.php"
                    class="block px-4 py-2 text-day-secondary font-bold hover:bg-gray-100 text-center">Teacher Login</a>
                <a href="admin_login.php"
                    class="block px-4 py-2 text-day-secondary font-bold hover:bg-gray-100 text-center">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu-container fixed top-16 left-0 w-full shadow-lg p-6 z-40 md:hidden">
        <a href="index.php" class="block py-2 text-day-secondary hover:text-blue-600">Home</a>
        <a href="about.php" class="block py-2 text-day-secondary hover:text-blue-600">About</a>
        <a href="academic.php" class="block py-2 text-day-secondary hover:text-blue-600">Academics</a>
        <a href="department.php" class="block py-2 text-day-secondary hover:text-blue-600">Departments</a>
        <a href="teachers.php" class="block py-2 text-blue-600">Teachers</a>
        <a href="students.php" class="block py-2 text-day-secondary hover:text-blue-600">Students</a>
        <a href="notice.php" class="block py-2 text-day-secondary hover:text-blue-600">Notice</a>

        <!-- Mobile Login Button -->
        <button id="mobileLoginButton" class="w-full mt-4 bg-blue-600 text-white py-2 rounded-md">Login</button>
    </div>

    <header class="header-hero pt-12 text-white">
        <!-- Banner Animation Elements -->
        <div class="banner-particle"></div>
        <div class="banner-particle"></div>
        <div class="banner-particle"></div>
        <div class="banner-particle"></div>
        
        <div class="header-content p-8 md:p-12 rounded-3xl mx-auto max-w-4xl text-center transform transition-transform">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 floating-text">Meet Our Teachers</h1>
            <p class="text-lg md:text-xl text-gray-200 mb-6 slide-in">
                Explore the dedicated and experienced instructors at Barishal Polytechnic Institute.
            </p>
            <div class="mt-8">
                <div class="inline-block stats-counter rounded-full px-6 py-3">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>
                    <span class="font-medium"><?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM teachers");
                        echo $stmt->fetchColumn();
                    ?> Qualified Teachers</span>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-16">
        <!-- Welcome Section -->
        <div class="section-card p-6 md:p-8 mb-16">
            <h2 class="text-2xl md:text-3xl font-bold readable-text mb-6 text-center">
                <i class="fas fa-handshake mr-3 section-icon pulse"></i>Welcome to Our Academic Community
            </h2>
            <div class="max-w-4xl mx-auto text-justify readable-text-light leading-relaxed">
                <p class="mb-4">
                    At Barishal Polytechnic Institute, our faculty is the heart of our academic excellence. They are not
                    just teachers, but mentors and innovators dedicated to shaping the next generation of engineers and
                    technologists. Our instructors bring a wealth of real-world experience and a passion for education
                    to the classroom, ensuring every student receives a high-quality, practical education.
                </p>
                <p>
                    We believe in a hands-on approach to learning, and our faculty members are committed to fostering an
                    environment where curiosity thrives and creativity is celebrated. Get to know the brilliant minds
                    who inspire our students every day.
                </p>
            </div>
        </div>

        <?php
        // Fetch all teachers ordered by designation and name
        $stmt = $pdo->query("
            SELECT * FROM teachers
            ORDER BY department ASC,
            CASE
                WHEN designation = 'Chief Instructor & Head of the Department' THEN 1
                WHEN designation = 'Instructor' THEN 2
                WHEN designation = 'Workshop Super' THEN 3
                WHEN designation = 'Junior Instructor' THEN 4
                ELSE 5
            END, name ASC
        ");
        $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Group teachers by department
        $departments = [];
        foreach ($teachers as $t) {
            $departments[$t['department']][] = $t;
        }
        ?>

        <!-- Computer Departments -->
        <?php foreach ($departments as $deptName => $deptTeachers): ?>
            <section class="section-card p-6 md:p-8 mb-16">
                <h2 class="text-2xl md:text-3xl font-bold readable-text mb-8">
                    <i class="fas fa-chalkboard-teacher mr-3 section-icon pulse"></i>
                    <?php echo htmlspecialchars($deptName); ?>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    <?php foreach ($deptTeachers as $t):
                        $img = !empty($t['image']) ? 'uploads/teachers/' . htmlspecialchars($t['image']) : '/assets/images/default-teacher.png';
                    ?>
                        <div class="teacher-card text-center"
                            onclick='openTeacherModal(<?php echo htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8'); ?>)'>
                            <div class="teacher-image-container bg-gradient-to-b from-blue-100 to-gray-50 pt-8 pb-4">
                                <img src="<?php echo $img; ?>" alt="Photo of <?php echo htmlspecialchars($t['name']); ?>"
                                    class="teacher-image w-32 h-32 rounded-full mx-auto border-4 border-white shadow-lg object-cover">
                            </div>
                            <div class="p-6">
                                <h3 class="font-bold text-xl readable-text mb-1"><?php echo htmlspecialchars($t['name']); ?>
                                </h3>
                                <p class="text-blue-600 font-semibold text-sm">
                                    <?php echo htmlspecialchars($t['designation']); ?></p>
                                <p class="text-sm readable-text-light mt-2"><?php echo htmlspecialchars($t['department']); ?></p>
                                <div class="mt-4 flex justify-center space-x-3">
                                    <?php if (!empty($t['phone'])): ?>
                                        <a href="tel:<?php echo htmlspecialchars($t['phone']); ?>" class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-phone"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!empty($t['email'])): ?>
                                        <a href="mailto:<?php echo htmlspecialchars($t['email']); ?>" class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

        <!-- Key Departments -->
        <div class="section-card p-6 md:p-8 mt-16">
            <h2 class="text-2xl md:text-3xl font-bold readable-text mb-8 text-center">
                <i class="fas fa-microchip mr-3 section-icon pulse"></i>Our Key Departments
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="department-card p-6 text-center floating">
                    <div class="text-4xl text-blue-500 mb-4"><i class="fas fa-building"></i></div>
                    <h3 class="font-bold text-lg mb-2 readable-text">Civil Technology</h3>
                    <p class="text-sm readable-text-light">
                        Building the world of tomorrow with practical skills in construction, infrastructure, and
                        structural design.
                    </p>
                </div>
                <div class="department-card p-6 text-center floating" style="animation-delay: 0.5s;">
                    <div class="text-4xl text-yellow-500 mb-4"><i class="fas fa-bolt"></i></div>
                    <h3 class="font-bold text-lg mb-2 readable-text">Electrical Technology</h3>
                    <p class="text-sm readable-text-light">
                        Igniting careers in power generation, electronics, and control systems with hands-on training.
                    </p>
                </div>
                <div class="department-card p-6 text-center floating" style="animation-delay: 1s;">
                    <div class="text-4xl text-red-500 mb-4"><i class="fas fa-cogs"></i></div>
                    <h3 class="font-bold text-lg mb-2 readable-text">Mechanical Technology</h3>
                    <p class="text-sm readable-text-light">
                        Innovating for the future by mastering the principles of machinery, design, and manufacturing.
                    </p>
                </div>
                <div class="department-card p-6 text-center floating" style="animation-delay: 1.5s;">
                    <div class="text-4xl text-green-500 mb-4"><i class="fas fa-laptop-code"></i></div>
                    <h3 class="font-bold text-lg mb-2 readable-text">Computer Science & Technology</h3>
                    <p class="text-sm readable-text-light">
                        Pioneering the future with cutting-edge programming, software development, and networking
                        courses.
                    </p>
                </div>
            </div>
        </div>

        <!-- Vision & Mission -->
        <div class="section-card p-6 md:p-8 mt-16">
            <h2 class="text-2xl md:text-3xl font-bold readable-text mb-8 text-center">
                <i class="fas fa-bullseye mr-3 section-icon pulse"></i>Our Vision & Mission
            </h2>
            <div class="readable-text-light max-w-4xl mx-auto">
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="department-card p-6">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">Vision</h3>
                        <p class="readable-text-light">
                            To be the leading polytechnic institute in Bangladesh, producing highly skilled, innovative, and
                            ethically sound professionals who can meet the challenges of the modern industrial world and
                            contribute to national development.
                        </p>
                    </div>
                    <div class="department-card p-6">
                        <h3 class="text-xl font-semibold text-green-700 mb-2">Mission</h3>
                        <ul class="list-disc list-inside space-y-2 readable-text-light">
                            <li>To provide quality technical education and hands-on training that aligns with industry demands.
                            </li>
                            <li>To foster a learning environment that encourages creativity, critical thinking, and
                                problem-solving skills.</li>
                            <li>To ensure students are equipped with professional values, communication skills, and leadership
                                qualities.</li>
                            <li>To promote research and innovation for the betterment of society and the industrial sector.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Teacher Modal -->
    <div class="modal fade" id="teacherModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-xl font-bold">Teacher Profile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-6">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="flex flex-col items-center text-center md:col-span-1">
                            <img id="teacherModalImage" src="" alt="Teacher Photo"
                                class="w-40 h-40 rounded-full border-4 border-gray-200 shadow-lg object-cover">
                            <h3 id="teacherModalName" class="text-2xl font-bold mt-4 readable-text"></h3>
                            <p id="teacherModalDesignation" class="text-blue-600 font-semibold"></p>
                        </div>
                        <div class="md:col-span-2">
                            <h4 class="text-lg font-semibold border-b pb-2 mb-4 readable-text">Details</h4>
                            <div class="space-y-3 readable-text-light">
                                <p><strong class="readable-text">Department:</strong> <span id="teacherModalDepartment"></span></p>
                                <p><strong class="readable-text">Shift:</strong> <span id="teacherModalShift"></span></p>
                                <p><strong class="readable-text">Qualification:</strong> <span id="teacherModalQualification"></span></p>
                                <p><strong><i class="fas fa-phone-alt text-blue-500 mr-2"></i>Phone:</strong>
                                    <a id="teacherModalPhone" href="#" class="text-blue-600 hover:underline"></a>
                                </p>
                                <p><strong><i class="fas fa-envelope text-blue-500 mr-2"></i>Email:</strong>
                                    <a id="teacherModalEmail" href="#" class="text-blue-600 hover:underline"></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Custom cursor functionality
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');
        
        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            setTimeout(() => {
                cursorFollower.style.left = e.clientX + 'px';
                cursorFollower.style.top = e.clientY + 'px';
            }, 100);
        });
        
        document.addEventListener('mousedown', () => {
            cursor.style.transform = 'scale(0.5)';
            cursorFollower.style.transform = 'scale(1.2)';
        });
        
        document.addEventListener('mouseup', () => {
            cursor.style.transform = 'scale(1)';
            cursorFollower.style.transform = 'scale(1)';
        });
        
        // Interactive elements
        const interactiveElements = document.querySelectorAll('a, button, .accordion-button, .theme-toggle, .teacher-card, .department-card');
        
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.style.transform = 'scale(1.5)';
                cursorFollower.style.transform = 'scale(1.5)';
            });
            
            el.addEventListener('mouseleave', () => {
                cursor.style.transform = 'scale(1)';
                cursorFollower.style.transform = 'scale(1)';
            });
        });

        // Day/Night toggle functionality
        const themeToggle = document.querySelector('.theme-toggle');
        const body = document.body;
        
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('night-mode');
            
            if (body.classList.contains('night-mode')) {
                localStorage.setItem('theme', 'night');
            } else {
                localStorage.setItem('theme', 'day');
            }
        });
        
        // Check for saved theme preference
        if (localStorage.getItem('theme') === 'night') {
            body.classList.add('night-mode');
        }

        // Existing functionality
        const loginButton = document.getElementById('logoButton');
        const loginDropdown = document.getElementById('loginDropdown');
        const mobileMenuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileLoginButton = document.getElementById('mobileLoginButton');

        // Toggle the dropdown menu on button click
        if (loginButton) {
            loginButton.addEventListener('click', (event) => {
                loginDropdown.classList.toggle('show');
                event.stopPropagation();
            });
        }

        // Hide the dropdown when clicking outside of it
        window.addEventListener('click', (event) => {
            if (loginDropdown && !loginDropdown.contains(event.target) && loginButton && !loginButton.contains(event.target)) {
                loginDropdown.classList.remove('show');
            }
        });

        // Toggle mobile menu visibility
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('show');
        });

        // Toggle login dropdown for mobile button
        mobileLoginButton.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            loginDropdown.classList.toggle('show');
        });

        // Hide mobile menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('show');
            });
        });

        function openTeacherModal(teacher) {
            const defaultImg = '/assets/images/default-teacher.png';
            const teacherImg = teacher.image ? `uploads/teachers/${teacher.image}` : defaultImg;

            document.getElementById('teacherModalImage').src = teacherImg;
            document.getElementById('teacherModalName').textContent = teacher.name;
            document.getElementById('teacherModalDesignation').textContent = teacher.designation;
            document.getElementById('teacherModalDepartment').textContent = teacher.department;
            document.getElementById('teacherModalShift').textContent = teacher.shift;
            document.getElementById('teacherModalQualification').textContent = teacher.qualification;

            const phoneLink = document.getElementById('teacherModalPhone');
            phoneLink.textContent = teacher.phone;
            phoneLink.href = `tel:${teacher.phone}`;

            const emailLink = document.getElementById('teacherModalEmail');
            emailLink.textContent = teacher.email;
            emailLink.href = `mailto:${teacher.email}`;

            new bootstrap.Modal(document.getElementById('teacherModal')).show();
        }
    </script>

</body>

</html>