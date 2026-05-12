<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About BPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #1e40af;
            --bg-color: #f0f4f8;
            --text-color: #1f2937;
            --card-bg: #ffffff;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        .dark-mode {
            --primary-color: #60a5fa;
            --secondary-color: #93c5fd;
            --bg-color: #111827;
            --text-color: #f9fafb;
            --card-bg: #1f2937;
            --shadow-color: rgba(0, 0, 0, 0.3);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.5s ease, color 0.5s ease;
            cursor: none; /* Hide default cursor */
        }

        .header-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url("Images/Hero.jpg") no-repeat center center;
            background-size: cover;
        }

        .dropdown-menu {
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        /* Mobile menu specific styling */
        .mobile-menu-container {
            transition: all 0.3s ease-in-out;
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        .mobile-menu-container.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Night mode toggle button */
        .toggle-container {
            position: relative;
            width: 60px;
            height: 30px;
            background-color: #ccc;
            border-radius: 15px;
            cursor: none;
            transition: background-color 0.3s;
        }

        .toggle-container.active {
            background-color: var(--primary-color);
        }

        .toggle-button {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s;
        }

        .toggle-container.active .toggle-button {
            transform: translateX(30px);
        }

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        /* Bubble animation */
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.3), rgba(255,255,255,0));
            pointer-events: none;
            z-index: -1;
            transition: transform 0.3s ease-out;
        }

        /* Text animation */
        .animate-text {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--primary-color));
            background-size: 200% auto;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            to {
                background-position: 200% center;
            }
        }

        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        /* Fade in animation */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Staggered animation for cards */
        .stagger-item {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .stagger-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Scroll to top button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            z-index: 1000;
            opacity: 0;
            transform: translateY(100px);
        }

        .scroll-to-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-to-top:hover {
            background-color: var(--secondary-color);
            transform: translateY(-5px);
        }

        /* Enhanced Cursor effects */
        .cursor-dot {
            position: fixed;
            top: 0;
            left: 0;
            width: 8px;
            height: 8px;
            background-color: var(--primary-color);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
        }

        .cursor-outline {
            position: fixed;
            top: 0;
            left: 0;
            width: 40px;
            height: 40px;
            border: 2px solid var(--primary-color);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9998;
            transition: all 0.2s ease-out;
        }

        .cursor-dot.active, .cursor-outline.active {
            transform: scale(1.5);
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .cursor-outline.hover {
            transform: scale(1.5);
            border-color: var(--secondary-color);
        }

        /* Card hover effects */
        .info-card {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: none;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .info-card:hover::before {
            left: 100%;
        }

        /* Timeline styling */
        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background-color: var(--primary-color);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
            border-radius: 10px;
        }

        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }

        .timeline-item:nth-child(odd) {
            left: 0;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
        }

        .timeline-content {
            padding: 20px 30px;
            background-color: var(--card-bg);
            position: relative;
            border-radius: 6px;
            box-shadow: 0 4px 8px var(--shadow-color);
            cursor: none;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            right: -13px;
            background-color: var(--card-bg);
            border: 4px solid var(--primary-color);
            top: 15px;
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-item:nth-child(even)::after {
            left: -12px;
        }

        /* Stats counter animation */
        .counter {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        /* Image hover effects */
        .image-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: none;
        }

        .image-hover:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        /* Ensure all interactive elements work with custom cursor */
        a, button, .toggle-container, .scroll-to-top, .info-card, .timeline-content, .image-hover {
            cursor: none;
        }
    </style>
</head>

<body class="text-gray-800">

    <!-- Enhanced Custom Cursor -->
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    <!-- Night Mode Toggle -->
    <div class="fixed top-24 right-4 z-50 flex items-center space-x-2 bg-white dark:bg-gray-800 p-2 rounded-full shadow-lg">
        <i class="fas fa-sun text-yellow-500"></i>
        <div id="nightModeToggle" class="toggle-container">
            <div class="toggle-button"></div>
        </div>
        <i class="fas fa-moon text-blue-500"></i>
    </div>

    <!-- Scroll to Top Button -->
    <div id="scrollToTop" class="scroll-to-top">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white dark:bg-gray-800 shadow-lg py-[10px] px-4 md:px-8 flex justify-between items-center transition-colors duration-300">

        <!-- Logo -->
        <a href="index.php" class="flex items-center space-x-2 cursor-none">
            <img src="Images/Logo.png" alt="BPI Logo" class="h-12 w-12">
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-6">
            <a href="index.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition cursor-none">Home</a>
            <a href="about.php" class="font-bold text-blue-600 dark:text-blue-400 cursor-none">About</a>
            <a href="academic.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition cursor-none">Academic</a>
            <a href="department.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition cursor-none">Departments</a>
            <a href="teachers.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition cursor-none">Teachers</a>
            <a href="students.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition cursor-none">Students</a>
            <a href="notice.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition cursor-none">Notice</a>
        </div>

        <!-- Right Section -->
        <div class="flex items-center space-x-4 relative">
            <!-- Desktop Login -->
            <button id="logoButton"
                class="hidden md:flex items-center space-x-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none cursor-none">
                <span class="font-bold">Login</span>
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-600 text-white pulse">
                    <i class="fas fa-user"></i>
                </div>
            </button>

            <!-- Mobile Menu Button -->
            <button id="menuButton" class="md:hidden text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none cursor-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>

            <!-- Dropdown Menu -->
            <div id="loginDropdown"
                class="dropdown-menu absolute top-full right-0 mt-3 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl py-2 z-50 cursor-none">
                <a href="student-login.php"
                    class="block px-4 py-2 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 text-center cursor-none">Student Login</a>
                <a href="teacher-login.php"
                    class="block px-4 py-2 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 text-center cursor-none">Teacher Login</a>
                <a href="admin_login.php"
                    class="block px-4 py-2 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 text-center cursor-none">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu-container fixed top-16 left-0 w-full bg-white dark:bg-gray-800 shadow-lg p-6 z-40 md:hidden cursor-none">
        <a href="index.php" class="block py-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 cursor-none">Home</a>
        <a href="about.php" class="block py-2 text-blue-600 dark:text-blue-400 cursor-none">About</a>
        <a href="academic.php" class="block py-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 cursor-none">Academics</a>
        <a href="department.php" class="block py-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 cursor-none">Departments</a>
        <a href="teachers.php" class="block py-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 cursor-none">Teachers</a>
        <a href="students.php" class="block py-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 cursor-none">Students</a>
        <a href="notice.php" class="block py-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 cursor-none">Notice</a>

        <!-- Mobile Login Button -->
        <button id="mobileLoginButton" class="w-full mt-4 bg-blue-600 text-white py-2 rounded-md pulse cursor-none">Login</button>
    </div>

    <!-- Hero Section -->
    <header class="header-hero pt-12 text-white">
        <div class="p-8 md:p-12 rounded-3xl mx-auto max-w-3xl text-center transform transition-transform floating">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 animate-text">About Our Institute</h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8 fade-in">
                Leading the way in technical education and innovation since its inception.
            </p>
        </div>
    </header>

    <!-- Main Content Sections -->
    <main class="container mx-auto p-6 md:p-12 space-y-16">

        <!-- Stats Section -->
        <section class="bg-gradient-to-r from-blue-500 to-indigo-600 p-8 md:p-12 rounded-3xl shadow-xl text-white">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="stagger-item" data-index="0">
                    <div class="counter" data-target="60">0</div>
                    <p class="text-lg">Years of Excellence</p>
                </div>
                <div class="stagger-item" data-index="1">
                    <div class="counter" data-target="5000">0</div>
                    <p class="text-lg">Students</p>
                </div>
                <div class="stagger-item" data-index="2">
                    <div class="counter" data-target="200">0</div>
                    <p class="text-lg">Faculty Members</p>
                </div>
                <div class="stagger-item" data-index="3">
                    <div class="counter" data-target="9">0</div>
                    <p class="text-lg">Departments</p>
                </div>
            </div>
        </section>

        <!-- Welcome Section -->
        <section class="bg-white dark:bg-gray-800 p-8 md:p-12 rounded-3xl shadow-xl transition-colors duration-300">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
                    <img src="images/ab1.jpg" alt="Welcome to BPI" class="rounded-2xl shadow-lg w-full image-hover">
                </div>
                <div class="fade-in">
                    <h2 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">Welcome to Barisal Polytechnic Institute</h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4 text-justify">
                        Barisal Polytechnic Institute (BPI) is a beacon of technical excellence in Bangladesh. Established with the vision to foster innovation and practical skills, we have been shaping the future of young engineers and technicians for decades. Our commitment to providing a high-quality, hands-on learning experience sets us apart.
                    </p>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-justify">
                        We believe in a holistic education that not only equips students with technical expertise but also instills strong ethical values and leadership qualities. Our campus is a vibrant community where students can thrive both academically and personally.
                    </p>
                </div>
            </div>
        </section>

        <!-- Mission & Vision Section -->
        <section class="bg-blue-50 dark:bg-blue-900 p-8 md:p-12 rounded-3xl shadow-xl transition-colors duration-300">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="fade-in">
                    <h2 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">Our Mission & Vision</h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4 text-justify">
                        Our <strong class="text-blue-600 dark:text-blue-400">mission</strong> is to provide an inclusive and dynamic learning environment that prepares students for the challenges of a rapidly evolving technological world. We aim to produce highly skilled, competent, and socially responsible graduates who can contribute significantly to the national and global economy.
                    </p>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-justify">
                        Our <strong class="text-blue-600 dark:text-blue-400">vision</strong> is to be a nationally recognized leader in technical and vocational education, known for our innovative curriculum, cutting-edge research, and strong industry partnerships. We aspire to empower every student to achieve their full potential and become an agent of positive change.
                    </p>
                </div>
                <div class="p-4 rounded-lg bg-white dark:bg-gray-800">
                    <img src="images/ab2.jpg" alt="Mission & Vision" class="rounded-2xl shadow-lg w-full image-hover">
                </div>
            </div>
        </section>

        <!-- Our History Section -->
        <section class="bg-white dark:bg-gray-800 p-8 md:p-12 rounded-3xl shadow-xl border-t-4 border-blue-500 transition-colors duration-300">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800 dark:text-white">Our History</h2>
            <div class="max-w-4xl mx-auto text-gray-700 dark:text-gray-300 leading-relaxed">
                <p class="mb-4 text-justify">
                    Barisal Polytechnic Institute was established in 1962 and has since played a pivotal role in the technical education landscape of Bangladesh. Starting with a few departments, the institute has grown significantly over the decades, adding more courses and modern facilities to meet the growing demands of the industry.
                </p>
                <p class="mb-4 text-justify">
                    Throughout its history, BPI has been committed to adapting its curriculum to stay ahead of technological advancements. Our alumni have gone on to achieve great success in various fields, both locally and internationally, a testament to the quality of education provided here.
                </p>
                <p class="text-justify">
                    Today, we stand as a premier institution, proud of our heritage and excited about the future. We continue to innovate and expand our offerings to provide the best possible education for our students.
                </p>
            </div>
            
            <!-- Timeline -->
            <div class="mt-12">
                <h3 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-white">Our Journey</h3>
                <div class="timeline">
                    <div class="timeline-item stagger-item" data-index="0">
                        <div class="timeline-content">
                            <h4 class="font-bold text-lg text-gray-800 dark:text-white">1962</h4>
                            <p class="text-gray-700 dark:text-gray-300">Barisal Polytechnic Institute was established with a vision to provide quality technical education.</p>
                        </div>
                    </div>
                    <div class="timeline-item stagger-item" data-index="1">
                        <div class="timeline-content">
                            <h4 class="font-bold text-lg text-gray-800 dark:text-white">1970s</h4>
                            <p class="text-gray-700 dark:text-gray-300">Expanded course offerings and infrastructure to accommodate growing student population.</p>
                        </div>
                    </div>
                    <div class="timeline-item stagger-item" data-index="2">
                        <div class="timeline-content">
                            <h4 class="font-bold text-lg text-gray-800 dark:text-white">1990s</h4>
                            <p class="text-gray-700 dark:text-gray-300">Introduced modern technologies and updated curriculum to meet industry demands.</p>
                        </div>
                    </div>
                    <div class="timeline-item stagger-item" data-index="3">
                        <div class="timeline-content">
                            <h4 class="font-bold text-lg text-gray-800 dark:text-white">2010s</h4>
                            <p class="text-gray-700 dark:text-gray-300">Digital transformation with computer labs and modern teaching methodologies.</p>
                        </div>
                    </div>
                    <div class="timeline-item stagger-item" data-index="4">
                        <div class="timeline-content">
                            <h4 class="font-bold text-lg text-gray-800 dark:text-white">Present</h4>
                            <p class="text-gray-700 dark:text-gray-300">Continuing to innovate with new programs and state-of-the-art facilities.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Values Section -->
        <section class="bg-gradient-to-br from-indigo-500 to-purple-600 p-8 md:p-12 rounded-3xl shadow-xl text-white">
            <h2 class="text-3xl font-bold mb-8 text-center">Our Core Values</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="info-card bg-white/10 backdrop-blur-sm p-6 rounded-2xl stagger-item" data-index="0">
                    <div class="text-4xl mb-4 text-center"><i class="fas fa-graduation-cap"></i></div>
                    <h3 class="text-xl font-bold mb-2 text-center">Excellence</h3>
                    <p class="text-center">We strive for the highest standards in education, research, and innovation.</p>
                </div>
                <div class="info-card bg-white/10 backdrop-blur-sm p-6 rounded-2xl stagger-item" data-index="1">
                    <div class="text-4xl mb-4 text-center"><i class="fas fa-users"></i></div>
                    <h3 class="text-xl font-bold mb-2 text-center">Integrity</h3>
                    <p class="text-center">We uphold honesty, transparency, and ethical behavior in all our actions.</p>
                </div>
                <div class="info-card bg-white/10 backdrop-blur-sm p-6 rounded-2xl stagger-item" data-index="2">
                    <div class="text-4xl mb-4 text-center"><i class="fas fa-handshake"></i></div>
                    <h3 class="text-xl font-bold mb-2 text-center">Collaboration</h3>
                    <p class="text-center">We foster partnerships with industry and community for mutual growth.</p>
                </div>
            </div>
        </section>

        <!-- Contact Section from Homepage -->
        <section class="bg-gray-100 dark:bg-gray-700 p-8 md:p-12 rounded-3xl shadow-xl transition-colors duration-300">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800 dark:text-white">Contact Us</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="flex flex-col items-center p-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm info-card">
                    <div class="text-4xl text-blue-600 dark:text-blue-400 mb-4"><i class="fas fa-map-marker-alt"></i></div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">Address</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-center">Barisal Polytechnic Institute, Barisal Sadar-8200, Barishal,
                        Bangladesh</p>
                </div>
                <div class="flex flex-col items-center p-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm info-card">
                    <div class="text-4xl text-blue-600 dark:text-blue-400 mb-4"><i class="fas fa-phone-alt"></i></div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">Get in Touch</h3>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-300 text-center">
                        <li><a href="tel:+8801711234567" class="hover:text-blue-600 dark:hover:text-blue-400 transition duration-300 cursor-none">Phone: +880 1711-234567</a></li>
                        <li><a href="mailto:info@bpi.edu.bd" class="hover:text-blue-600 dark:hover:text-blue-400 transition duration-300 cursor-none">Email: info@bpi.edu.bd</a></li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Section -->
    <?php include_once 'includes/footer.php'; ?>

    <script>
        // Night mode functionality
        const nightModeToggle = document.getElementById('nightModeToggle');
        const body = document.body;

        // Check for saved theme preference or respect OS preference
        if (localStorage.getItem('theme') === 'dark' || 
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            body.classList.add('dark-mode');
            nightModeToggle.classList.add('active');
        }

        // Toggle night mode
        nightModeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            nightModeToggle.classList.toggle('active');
            
            // Save user preference
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });

        // Enhanced Custom Cursor
        const cursorDot = document.querySelector('.cursor-dot');
        const cursorOutline = document.querySelector('.cursor-outline');
        
        document.addEventListener('mousemove', (e) => {
            // Position the dot
            cursorDot.style.left = e.clientX + 'px';
            cursorDot.style.top = e.clientY + 'px';
            
            // Position the outline with a slight delay for smooth effect
            setTimeout(() => {
                cursorOutline.style.left = (e.clientX - 20) + 'px';
                cursorOutline.style.top = (e.clientY - 20) + 'px';
            }, 50);
        });

        document.addEventListener('mousedown', () => {
            cursorDot.classList.add('active');
            cursorOutline.classList.add('active');
        });

        document.addEventListener('mouseup', () => {
            cursorDot.classList.remove('active');
            cursorOutline.classList.remove('active');
        });

        // Add hover effect for interactive elements
        const interactiveElements = document.querySelectorAll('a, button, .toggle-container, .scroll-to-top, .info-card, .timeline-content, .image-hover');
        
        interactiveElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                cursorOutline.classList.add('hover');
            });
            
            element.addEventListener('mouseleave', () => {
                cursorOutline.classList.remove('hover');
            });
        });

        // Bubble animation
        document.addEventListener('mousemove', (e) => {
            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            
            // Random size between 5 and 15px
            const size = Math.random() * 10 + 5;
            bubble.style.width = `${size}px`;
            bubble.style.height = `${size}px`;
            
            // Position at mouse coordinates
            bubble.style.left = `${e.pageX}px`;
            bubble.style.top = `${e.pageY}px`;
            
            // Random color with opacity
            const colors = ['rgba(59, 130, 246, 0.3)', 'rgba(30, 64, 175, 0.3)', 'rgba(96, 165, 250, 0.3)'];
            const randomColor = colors[Math.floor(Math.random() * colors.length)];
            bubble.style.background = `radial-gradient(circle at 30% 30%, ${randomColor}, rgba(255,255,255,0))`;
            
            document.body.appendChild(bubble);
            
            // Remove bubble after animation
            setTimeout(() => {
                bubble.remove();
            }, 1000);
        });

        // Scroll to top functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Staggered animation for cards
        const staggerItems = document.querySelectorAll('.stagger-item');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const index = entry.target.getAttribute('data-index');
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 100); // 100ms delay between each item
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        staggerItems.forEach(item => {
            observer.observe(item);
        });

        // Fade in animation for hero text
        const fadeInElements = document.querySelectorAll('.fade-in');
        
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, 300);
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        fadeInElements.forEach(element => {
            fadeObserver.observe(element);
        });

        // Counter animation for stats
        const counters = document.querySelectorAll('.counter');
        
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = +counter.getAttribute('data-target');
                    const duration = 2000; // 2 seconds
                    const step = target / (duration / 16); // 60fps
                    
                    let current = 0;
                    
                    const updateCounter = () => {
                        current += step;
                        if (current < target) {
                            counter.textContent = Math.ceil(current);
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.textContent = target;
                        }
                    };
                    
                    updateCounter();
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => {
            counterObserver.observe(counter);
        });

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
            if (!loginDropdown.contains(event.target) && loginButton && !loginButton.contains(event.target)) {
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
    </script>

</body>

</html>