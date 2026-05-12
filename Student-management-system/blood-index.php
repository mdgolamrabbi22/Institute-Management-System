<?php
// blood/index.php
session_start();
include_once 'includes/db.php'; 

// Filters from GET
$blood = isset($_GET['blood']) ? trim($_GET['blood']) : '';
$max_days = isset($_GET['max_days']) ? (int)$_GET['max_days'] : 365; // default large

// Build query
$sql = "SELECT bd.*, u.role AS user_role, u.reg_no AS reg_no FROM blood_donors bd
        LEFT JOIN users u ON bd.user_id = u.id
        WHERE 1=1";
$params = [];

if ($blood !== '') {
    $sql .= " AND bd.blood_group = :blood";
    $params[':blood'] = $blood;
}
if ($max_days > 0 && $max_days < 3650) {
    // last_donation not null and within days
    $sql .= " AND (bd.last_donation IS NOT NULL AND bd.last_donation >= DATE_SUB(CURDATE(), INTERVAL :max_days DAY))";
    $params[':max_days'] = $max_days;
}

$sql .= " ORDER BY bd.available DESC, bd.created_at DESC LIMIT 500";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$donors = $stmt->fetchAll();

function days_ago($date) {
    if (!$date) return '-';
    $d1 = new DateTime($date);
    $d2 = new DateTime();
    $diff = $d2->diff($d1)->days;
    return $diff . ' day(s) ago';
}
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Blood Donors | Barisal Polytechnic Institute</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            primary: {
              50: '#fef2f2',
              100: '#fee2e2',
              200: '#fecaca',
              300: '#fca5a5',
              400: '#f87171',
              500: '#ef4444',
              600: '#dc2626',
              700: '#b91c1c',
              800: '#991b1b',
              900: '#7f1d1d',
            }
          },
          fontFamily: {
            'roboto': ['Roboto', 'sans-serif'],
          },
          animation: {
            'fade-in': 'fadeIn 0.5s ease-in-out',
            'slide-up': 'slideUp 0.5s ease-out',
            'pulse-slow': 'pulse 3s infinite',
          },
          keyframes: {
            fadeIn: {
              '0%': { opacity: '0' },
              '100%': { opacity: '1' },
            },
            slideUp: {
              '0%': { transform: 'translateY(20px)', opacity: '0' },
              '100%': { transform: 'translateY(0)', opacity: '1' },
            }
          }
        }
      }
    }
  </script>
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      cursor: none;
    }
    
    .cursor-dot {
      width: 8px;
      height: 8px;
      background-color: #dc2626;
      position: fixed;
      top: 0;
      left: 0;
      border-radius: 50%;
      pointer-events: none;
      z-index: 9999;
      transition: transform 0.1s;
    }
    
    .cursor-circle {
      width: 40px;
      height: 40px;
      border: 2px solid rgba(220, 38, 38, 0.5);
      position: fixed;
      top: 0;
      left: 0;
      border-radius: 50%;
      pointer-events: none;
      z-index: 9998;
      transition: all 0.15s ease-out;
    }
    
    .banner-bg {
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
    }
    
    .blood-drop {
      animation: pulse-slow 2s infinite;
    }
    
    .theme-transition {
      transition: background-color 0.3s, color 0.3s, border-color 0.3s;
    }
    
    .card-hover {
      transition: all 0.3s ease;
    }
    
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .search-highlight {
      background-color: #fef3c7;
      padding: 0 2px;
      border-radius: 2px;
    }
    
    .dark .search-highlight {
      background-color: #92400e;
    }
    
    .donor-card {
      transition: all 0.3s ease;
    }
    
    .available-pulse {
      animation: pulse 2s infinite;
    }
    
    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }
    
    .floating {
      animation: float 5s ease-in-out infinite;
    }
  </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 theme-transition">
  <!-- Custom Cursor -->
  <div class="cursor-dot"></div>
  <div class="cursor-circle"></div>

  <!-- Theme Toggle Button -->
  <button id="themeToggle" class="fixed top-24 right-4 z-50 flex items-center justify-center w-12 h-12 bg-white dark:bg-gray-800 rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
    <i class="fas fa-moon text-gray-700 dark:hidden"></i>
    <i class="fas fa-sun text-yellow-500 hidden dark:block"></i>
  </button>

  <!-- Navigation -->
  <nav class="sticky top-0 z-40 bg-white dark:bg-gray-800 shadow-lg py-3 px-4 md:px-8 flex justify-between items-center theme-transition">
    <!-- Logo -->
    <a href="index.php" class="flex items-center space-x-2 cursor-pointer">
      <img src="Images/Logo.png" alt="BPI Logo" class="h-12 w-12">
      <span class="text-xl font-bold text-gray-800 dark:text-white">BPI</span>
    </a>

    <!-- Desktop Menu -->
    <div class="hidden md:flex items-center space-x-6">
      <a href="index.php" class="text-blue-600 dark:text-blue-400 font-bold hover:text-blue-800 dark:hover:text-blue-300 transition-colors">Home</a>
      <a href="about.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">About</a>
      <a href="academic.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Academic</a>
      <a href="department.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Departments</a>
      <a href="teachers.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Teachers</a>
      <a href="students.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Students</a>
      <a href="blood-index.php" class="text-primary-600 dark:text-primary-400 font-bold border-b-2 border-primary-600 dark:border-primary-400">Blood Donor</a>
      <a href="notice.php" class="text-gray-600 dark:text-gray-300 font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Notice</a>
    </div>

    <!-- Right Section -->
    <div class="flex items-center space-x-4 relative">
      <!-- Desktop Login -->
      <button id="logoButton" class="hidden md:flex items-center space-x-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none transition-colors">
        <span class="font-semibold">Login</span>
        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-600 text-white hover:bg-blue-700 transition-colors">
          <i class="fas fa-user"></i>
        </div>
      </button>

      <!-- Mobile Menu Button -->
      <button id="menuButton" class="md:hidden text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none transition-colors">
        <i class="fas fa-bars text-2xl"></i>
      </button>

      <!-- Dropdown Menu -->
      <div id="loginDropdown" class="dropdown-menu absolute top-full right-0 mt-3 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl py-2 z-50 theme-transition hidden transform transition-all duration-300 origin-top-right">
        <a href="student-login.php" class="block px-4 py-2 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 text-center transition-colors">Student Login</a>
        <a href="teacher-login.php" class="block px-4 py-2 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 text-center transition-colors">Teacher Login</a>
        <a href="admin_login.php" class="block px-4 py-2 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 text-center transition-colors">Admin Login</a>
      </div>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="mobile-menu-container fixed top-16 left-0 w-full bg-white dark:bg-gray-800 shadow-lg p-6 z-40 md:hidden theme-transition transform -translate-y-full transition-transform duration-300">
    <a href="index.php" class="block py-3 text-blue-600 dark:text-blue-400 font-bold border-b border-gray-200 dark:border-gray-700">Home</a>
    <a href="about.php" class="block py-3 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">About</a>
    <a href="academic.php" class="block py-3 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Academics</a>
    <a href="department.php" class="block py-3 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Departments</a>
    <a href="teachers.php" class="block py-3 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Teachers</a>
    <a href="students.php" class="block py-3 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Students</a>
    <a href="blood-index.php" class="block py-3 text-primary-600 dark:text-primary-400 font-bold border-b border-gray-200 dark:border-gray-700">Blood Donor</a>
    <a href="notice.php" class="block py-3 text-gray-600 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Notice</a>

    <!-- Mobile Login Button -->
    <button id="mobileLoginButton" class="w-full mt-4 bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition-colors font-bold">Login</button>
  </div>

  <!-- Hero Section -->
  <section class="banner-bg py-20 md:py-28 text-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-r from-primary-900/80 to-primary-700/80"></div>
    <div class="container mx-auto px-4 relative z-10">
      <div class="max-w-3xl mx-auto text-center animate-fade-in">
        <div class="floating inline-block mb-6">
          <i class="fas fa-tint blood-drop text-6xl text-white"></i>
        </div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4 animate-slide-up">Blood Donor Section</h1>
        <p class="text-xl md:text-2xl mb-8 animate-slide-up">Donate blood. Save lives. Barishal Polytechnic Institute</p>
        <div class="flex flex-wrap justify-center gap-4 mt-8">
          <a href="#donors" class="bg-white text-primary-700 hover:bg-gray-100 font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:-translate-y-1 shadow-lg">
            Find Donors
          </a>
          <a href="blood-login.php" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary-700 font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:-translate-y-1">
            Become a Donor
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <main class="py-12 bg-gray-50 dark:bg-gray-900 theme-transition">
    <div class="container mx-auto px-4">
      <!-- Breadcrumb and Profile Links -->
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <nav class="flex items-center text-gray-600 dark:text-gray-300">
          <a href="index.php" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors flex items-center">
            <i class="fas fa-home mr-2"></i> Home
          </a>
          <span class="mx-2">/</span>
          <span class="text-primary-600 dark:text-primary-400 font-medium">Blood Donors</span>
        </nav>
        
        <div class="flex items-center space-x-4">
          <?php if(isset($_SESSION['user_id'])): ?>
            <a href="blood-profile.php" class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors font-medium">
              <i class="fas fa-user-circle mr-1"></i> Profile
            </a>
            <span class="text-gray-400">|</span>
            <a href="blood-logout.php" class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
              Logout
            </a>
          <?php else: ?>
            <a href="blood-login.php" class="text-sm text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 transition-colors font-medium">
              <i class="fas fa-sign-in-alt mr-1"></i> Profile / Login
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Search and Filter Controls -->
      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 mb-10 theme-transition">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
          <div class="w-full md:w-auto">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Find Blood Donors</h2>
            <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
              <!-- Live Search -->
              <div class="relative w-full md:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-search text-gray-400"></i>
                </div>
                <input 
                  type="text" 
                  id="liveSearch" 
                  class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent theme-transition" 
                  placeholder="Search by name, blood group..."
                >
              </div>
              
              <!-- Blood Group Filter -->
              <div class="w-full md:w-auto">
                <select id="bloodGroupFilter" class="w-full md:w-32 py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent theme-transition">
                  <option value="">All Blood</option>
                  <option value="A+">A+</option>
                  <option value="A-">A-</option>
                  <option value="B+">B+</option>
                  <option value="B-">B-</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB-</option>
                  <option value="O+">O+</option>
                  <option value="O-">O-</option>
                </select>
              </div>
              
              <!-- Availability Filter -->
              <div class="w-full md:w-auto">
                <select id="availabilityFilter" class="w-full md:w-40 py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent theme-transition">
                  <option value="all">All Status</option>
                  <option value="available">Available Only</option>
                  <option value="not-available">Not Available</option>
                </select>
              </div>
            </div>
          </div>
          
          <div class="w-full md:w-auto flex justify-end">
            <a href="blood-login.php" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-6 rounded-lg transition-colors duration-300 flex items-center">
              <i class="fas fa-plus-circle mr-2"></i> Add Profile
            </a>
          </div>
        </div>
        
        <!-- Days Filter -->
        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
          <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
            <span class="text-gray-700 dark:text-gray-300 font-medium whitespace-nowrap">Max days since last donation:</span>
            <div class="flex-1 flex items-center gap-4">
              <input 
                type="range" 
                id="daysRange" 
                min="0" 
                max="365" 
                value="<?=htmlspecialchars($max_days)?>" 
                class="w-full md:w-64 h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer"
              >
              <output id="daysOutput" class="text-primary-600 dark:text-primary-400 font-bold min-w-20 text-center"><?=htmlspecialchars($max_days)?> days</output>
            </div>
            <button id="applyFilters" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
              Apply Filters
            </button>
          </div>
        </div>
      </div>

      <!-- Donors Grid -->
      <div id="donors" class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Available Donors</h2>
        
        <div id="donorsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php if(empty($donors)): ?>
            <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow p-8 text-center theme-transition">
              <i class="fas fa-users text-5xl text-gray-400 mb-4"></i>
              <h3 class="text-xl font-bold text-gray-700 dark:text-gray-300 mb-2">No Donors Found</h3>
              <p class="text-gray-600 dark:text-gray-400 mb-6">কোনো ডোনার পাওয়া যায়নি। চেষ্টা করুন ফিল্টার হারালেন।</p>
              <a href="blood-login.php" class="inline-block bg-primary-600 hover:bg-primary-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                Become the First Donor
              </a>
            </div>
          <?php else: ?>
            <?php foreach($donors as $d): ?>
              <?php
                $ago = $d['last_donation'] ? days_ago($d['last_donation']) : 'Never';
                $available_class = $d['available'] ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                $available_text = $d['available'] ? 'Available' : 'Not Available';
                $available_icon = $d['available'] ? 'fa-check-circle' : 'fa-times-circle';
              ?>
              <div class="donor-card bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden theme-transition card-hover" data-name="<?=htmlspecialchars(strtolower($d['name']))?>" data-blood="<?=htmlspecialchars($d['blood_group'])?>" data-available="<?= $d['available'] ? 'true' : 'false' ?>">
                <div class="p-6">
                  <div class="flex justify-between items-start mb-4">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white"><?=htmlspecialchars($d['name'])?></h3>
                    <span class="<?= $available_class ?> text-xs font-bold py-1 px-3 rounded-full flex items-center <?= $d['available'] ? 'available-pulse' : '' ?>">
                      <i class="fas <?= $available_icon ?> mr-1"></i> <?= $available_text ?>
                    </span>
                  </div>
                  
                  <div class="flex items-center justify-between mb-4">
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                      ID: <?= $d['id'] ?> 
                      <?php if($d['user_role']): ?>
                        • <?=htmlspecialchars($d['user_role'])?>
                      <?php endif; ?>
                    </div>
                  </div>
                  
                  <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                      <div class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 font-bold text-lg py-2 px-4 rounded-lg">
                        <?=htmlspecialchars($d['blood_group'])?>
                      </div>
                    </div>
                    <div class="text-right">
                      <div class="text-sm text-gray-600 dark:text-gray-400">Last Donation</div>
                      <div class="text-sm font-medium text-gray-800 dark:text-white">
                        <?= $d['last_donation'] ? htmlspecialchars($d['last_donation']) : 'Never' ?>
                      </div>
                      <div class="text-xs text-gray-500 dark:text-gray-500">(<?= $ago ?>)</div>
                    </div>
                  </div>
                  
                  <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center text-gray-700 dark:text-gray-300">
                      <i class="fas fa-phone-alt mr-2 text-primary-600"></i>
                      <span class="font-medium"><?= htmlspecialchars($d['phone'] ?: 'Not provided') ?></span>
                    </div>
                    
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer Section -->
  <footer class="bg-gray-800 text-white py-12 theme-transition">
    <div class="container mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
          <h3 class="text-xl font-bold mb-4">Barisal Polytechnic Institute</h3>
          <p class="text-gray-400">Providing quality technical education since 1962. Empowering students with skills for the future.</p>
        </div>
        <div>
          <h3 class="text-xl font-bold mb-4">Quick Links</h3>
          <ul class="space-y-2">
            <li><a href="about.php" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
            <li><a href="academic.php" class="text-gray-400 hover:text-white transition-colors">Academics</a></li>
            <li><a href="department.php" class="text-gray-400 hover:text-white transition-colors">Departments</a></li>
            <li><a href="notice.php" class="text-gray-400 hover:text-white transition-colors">Notices</a></li>
          </ul>
        </div>
        <div>
          <h3 class="text-xl font-bold mb-4">Connect With Us</h3>
          <div class="flex space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>
      <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
        <p>&copy; 2023 Barisal Polytechnic Institute. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script>
    // Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;
    
    // Check for saved theme preference or respect OS preference
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      htmlElement.classList.add('dark');
    } else {
      htmlElement.classList.remove('dark');
    }
    
    themeToggle.addEventListener('click', () => {
      htmlElement.classList.toggle('dark');
      localStorage.setItem('theme', htmlElement.classList.contains('dark') ? 'dark' : 'light');
    });

    // Mobile Menu Toggle
    const menuButton = document.getElementById('menuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    
    menuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('-translate-y-full');
    });

    // Login Dropdown Toggle
    const logoButton = document.getElementById('logoButton');
    const loginDropdown = document.getElementById('loginDropdown');
    
    logoButton.addEventListener('click', () => {
      loginDropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!logoButton.contains(e.target) && !loginDropdown.contains(e.target)) {
        loginDropdown.classList.add('hidden');
      }
    });

    // Custom Cursor
    const cursorDot = document.querySelector('.cursor-dot');
    const cursorCircle = document.querySelector('.cursor-circle');
    
    document.addEventListener('mousemove', (e) => {
      cursorDot.style.left = e.clientX + 'px';
      cursorDot.style.top = e.clientY + 'px';
      
      setTimeout(() => {
        cursorCircle.style.left = e.clientX + 'px';
        cursorCircle.style.top = e.clientY + 'px';
      }, 100);
    });
    
    // Add hover effect for interactive elements
    const interactiveElements = document.querySelectorAll('a, button, input, select');
    
    interactiveElements.forEach(el => {
      el.addEventListener('mouseenter', () => {
        cursorDot.style.transform = 'scale(1.5)';
        cursorCircle.style.transform = 'scale(1.2)';
      });
      
      el.addEventListener('mouseleave', () => {
        cursorDot.style.transform = 'scale(1)';
        cursorCircle.style.transform = 'scale(1)';
      });
    });

    // Live Search Functionality
    const liveSearch = document.getElementById('liveSearch');
    const bloodGroupFilter = document.getElementById('bloodGroupFilter');
    const availabilityFilter = document.getElementById('availabilityFilter');
    const daysRange = document.getElementById('daysRange');
    const daysOutput = document.getElementById('daysOutput');
    const applyFilters = document.getElementById('applyFilters');
    const donorCards = document.querySelectorAll('.donor-card');
    
    // Update days output when range changes
    daysRange.addEventListener('input', () => {
      daysOutput.textContent = daysRange.value + ' days';
    });
    
    // Filter donors based on search and filters
    function filterDonors() {
      const searchTerm = liveSearch.value.toLowerCase();
      const bloodGroup = bloodGroupFilter.value;
      const availability = availabilityFilter.value;
      
      donorCards.forEach(card => {
        const name = card.getAttribute('data-name');
        const blood = card.getAttribute('data-blood');
        const isAvailable = card.getAttribute('data-available');
        
        const nameMatch = name.includes(searchTerm);
        const bloodMatch = bloodGroup === '' || blood === bloodGroup;
        let availabilityMatch = true;
        
        if (availability === 'available') {
          availabilityMatch = isAvailable === 'true';
        } else if (availability === 'not-available') {
          availabilityMatch = isAvailable === 'false';
        }
        
        if (nameMatch && bloodMatch && availabilityMatch) {
          card.style.display = 'block';
          // Highlight search term in name
          if (searchTerm) {
            const nameElement = card.querySelector('h3');
            const originalName = nameElement.getAttribute('data-original-name') || nameElement.textContent;
            nameElement.setAttribute('data-original-name', originalName);
            
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            const highlightedName = originalName.replace(regex, '<span class="search-highlight">$1</span>');
            nameElement.innerHTML = highlightedName;
          }
        } else {
          card.style.display = 'none';
        }
      });
      
      // Show message if no donors found
      const visibleCards = document.querySelectorAll('.donor-card[style="display: block"]');
      const noResultsElement = document.getElementById('noResults');
      
      if (visibleCards.length === 0) {
        if (!noResultsElement) {
          const noResults = document.createElement('div');
          noResults.id = 'noResults';
          noResults.className = 'col-span-full bg-white dark:bg-gray-800 rounded-xl shadow p-8 text-center theme-transition';
          noResults.innerHTML = `
            <i class="fas fa-search text-5xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 dark:text-gray-300 mb-2">No Donors Match Your Search</h3>
            <p class="text-gray-600 dark:text-gray-400">Try adjusting your filters or search terms.</p>
          `;
          document.getElementById('donorsGrid').appendChild(noResults);
        }
      } else if (noResultsElement) {
        noResultsElement.remove();
      }
    }
    
    // Event listeners for filters
    liveSearch.addEventListener('input', filterDonors);
    bloodGroupFilter.addEventListener('change', filterDonors);
    availabilityFilter.addEventListener('change', filterDonors);
    
    // Apply filters button (for days range)
    applyFilters.addEventListener('click', () => {
      // In a real implementation, this would submit the form with the selected filters
      // For now, we'll just show a message
      alert(`Filters applied! Max days since donation: ${daysRange.value}`);
      // You would typically submit the form here or make an AJAX request
      // document.querySelector('form').submit();
    });

    // Initialize filters with current values (if any)
    if (bloodGroupFilter) {
      bloodGroupFilter.value = "<?= $blood ?>";
    }
    
    // Initialize the filter on page load
    document.addEventListener('DOMContentLoaded', filterDonors);
  </script>
</body>
</html>