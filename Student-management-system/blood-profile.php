<?php
// blood/profile.php
session_start();
include_once 'includes/db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: blood-login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];
// fetch user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id'=>$uid]);
$user = $stmt->fetch();
if (!$user) {
    session_destroy();
    header("Location: blood-login.php");
    exit;
}

// fetch donor profile if exists (user_id link)
$donor = null;
$stmt2 = $pdo->prepare("SELECT * FROM blood_donors WHERE user_id = :uid LIMIT 1");
$stmt2->execute([':uid'=>$uid]);
$donor = $stmt2->fetch();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood = trim($_POST['blood_group'] ?? '');
    $last = trim($_POST['last_donation'] ?? '');
    $available = isset($_POST['available']) ? 1 : 0;

    if ($blood === '') $errors[] = "Blood group সিলেক্ট করুন।";

    if ($last !== '') {
        $d = date_create($last);
        if (!$d) $errors[] = "Invalid date.";
        else $last = $d->format('Y-m-d');
    } else {
        $last = null;
    }

    if (!$errors) {
        if ($donor) {
            $u = $pdo->prepare("UPDATE blood_donors SET blood_group=:blood, last_donation=:last, available=:available WHERE id=:id");
            $u->execute([':blood'=>$blood, ':last'=>$last, ':available'=>$available, ':id'=>$donor['id']]);
        } else {
            $i = $pdo->prepare("INSERT INTO blood_donors (user_id,name,phone,blood_group,last_donation,available) VALUES (:uid,:name,:phone,:blood,:last,:available)");
            $i->execute([':uid'=>$uid, ':name'=>$user['name'], ':phone'=>$user['phone'], ':blood'=>$blood, ':last'=>$last, ':available'=>$available]);
        }
        $success = true;
        // reload donor
        $stmt2->execute([':uid'=>$uid]);
        $donor = $stmt2->fetch();
    }
}

?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Donor Profile | Barisal Polytechnic Institute</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    
    .blood-drop {
      animation: pulse-slow 2s infinite;
    }
    
    .success-pulse {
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
  <!-- Theme Toggle Button -->
  <button id="themeToggle" class="fixed top-6 right-4 z-50 flex items-center justify-center w-12 h-12 bg-white dark:bg-gray-800 rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
    <i class="fas fa-moon text-gray-700 dark:hidden"></i>
    <i class="fas fa-sun text-yellow-500 hidden dark:block"></i>
  </button>


  <!-- Main Content -->
  <main class="py-8 md:py-12 bg-gray-50 dark:bg-gray-900 theme-transition">
    <div class="container mx-auto px-4 max-w-4xl">
      <!-- Header Section -->
      <div class="text-center mb-10 animate-fade-in">
        <div class="floating inline-block mb-4">
          <i class="fas fa-user-circle text-6xl text-primary-600"></i>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-2">Donor Profile</h1>
        <p class="text-gray-600 dark:text-gray-400 text-lg">Manage your blood donation information</p>
      </div>

      <!-- Profile Card -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden theme-transition card-hover">
        <!-- Profile Header -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-800 p-6 text-white">
          <div class="flex flex-col md:flex-row items-center justify-between">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
              <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-2xl"></i>
              </div>
              <div>
                <h2 class="text-2xl font-bold"><?=htmlspecialchars($user['name'])?></h2>
                <p class="text-primary-100">
                  <?=htmlspecialchars($user['role'])?>
                  <?php if($user['reg_no']): ?>
                    • Reg: <?=htmlspecialchars($user['reg_no'])?>
                  <?php endif; ?>
                </p>
              </div>
            </div>
            
            <?php if($donor && $donor['available']): ?>
              <div class="bg-green-500 text-white py-2 px-4 rounded-full flex items-center">
                <i class="fas fa-heart mr-2"></i>
                <span class="font-bold">Available to Donate</span>
              </div>
            <?php elseif($donor): ?>
              <div class="bg-gray-500 text-white py-2 px-4 rounded-full flex items-center">
                <i class="fas fa-clock mr-2"></i>
                <span class="font-bold">Currently Unavailable</span>
              </div>
            <?php else: ?>
              <div class="bg-yellow-500 text-white py-2 px-4 rounded-full flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-bold">Profile Incomplete</span>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Success/Error Messages -->
        <div class="px-6 pt-6">
          <?php if($success): ?>
            <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6 flex items-center success-pulse">
              <i class="fas fa-check-circle mr-2"></i>
              <span>Profile saved successfully!</span>
            </div>
          <?php endif; ?>
          
          <?php if($errors): ?>
            <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6">
              <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span class="font-bold">Please fix the following errors:</span>
              </div>
              <ul class="mt-2 ml-6 list-disc">
                <?php foreach($errors as $e): ?>
                  <li><?=htmlspecialchars($e)?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>

        <!-- Profile Form -->
        <form method="post" action="" class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div class="space-y-6">
              <h3 class="text-xl font-bold text-gray-800 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">
                <i class="fas fa-user mr-2 text-primary-600"></i>Personal Information
              </h3>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  <i class="fas fa-signature mr-1 text-gray-500"></i>Full Name
                </label>
                <div class="relative">
                  <input 
                    type="text" 
                    value="<?=htmlspecialchars($user['name'])?>" 
                    readonly
                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 theme-transition"
                  >
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <i class="fas fa-lock text-gray-400"></i>
                  </div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Name cannot be changed here</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  <i class="fas fa-phone mr-1 text-gray-500"></i>Phone Number
                </label>
                <div class="relative">
                  <input 
                    type="text" 
                    value="<?=htmlspecialchars($user['phone'] ?: '-')?>" 
                    readonly
                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 theme-transition"
                  >
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <i class="fas fa-lock text-gray-400"></i>
                  </div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Contact admin to change phone number</p>
              </div>
            </div>

            <!-- Donation Information -->
            <div class="space-y-6">
              <h3 class="text-xl font-bold text-gray-800 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">
                <i class="fas fa-tint mr-2 text-primary-600"></i>Donation Information
              </h3>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  <i class="fas fa-dna mr-1 text-gray-500"></i>Blood Group <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <select 
                    name="blood_group" 
                    required
                    class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 theme-transition appearance-none"
                  >
                    <option value="">Select Blood Group</option>
                    <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                      <option value="<?=$bg?>" <?= ($donor && $donor['blood_group']===$bg)?'selected':'' ?>><?=$bg?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <i class="fas fa-chevron-down text-gray-400"></i>
                  </div>
                </div>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  <i class="fas fa-calendar-alt mr-1 text-gray-500"></i>Last Donation Date
                </label>
                <div class="relative">
                  <input 
                    type="date" 
                    name="last_donation" 
                    value="<?= $donor && $donor['last_donation'] ? htmlspecialchars($donor['last_donation']) : '' ?>"
                    class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 theme-transition"
                  >
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Leave empty if you've never donated</p>
              </div>
              
              <div class="pt-4">
                <label class="flex items-center space-x-3 cursor-pointer">
                  <div class="relative">
                    <input 
                      type="checkbox" 
                      name="available" 
                      <?= $donor && $donor['available'] ? 'checked' : '' ?>
                      class="sr-only"
                      id="availability-checkbox"
                    >
                    <div class="toggle-bg bg-gray-200 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 h-6 w-11 rounded-full theme-transition"></div>
                    <div class="dot absolute left-1 top-1 bg-white dark:bg-gray-300 border border-gray-300 dark:border-gray-600 h-4 w-4 rounded-full transition theme-transition"></div>
                  </div>
                  <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    <i class="fas fa-heart mr-1 text-primary-600"></i>Available to donate blood
                  </span>
                </label>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 ml-11">
                  When checked, your profile will be visible to those seeking blood donors
                </p>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col md:flex-row justify-between items-center mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 gap-4">
            <div class="flex items-center space-x-4">
              <a href="blood-index.php" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors font-medium flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Back to Donors
              </a>
              <span class="text-gray-400">|</span>
              <a href="logout.php" class="text-gray-600 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 transition-colors font-medium flex items-center">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
              </a>
            </div>
            
            <button 
              type="submit" 
              class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
            >
              <i class="fas fa-save mr-2"></i> Save Profile
            </button>
          </div>
        </form>
      </div>

      <!-- Stats Card (if donor exists) -->
      <?php if($donor): ?>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center theme-transition card-hover">
            <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-tint text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Blood Group</h3>
            <p class="text-2xl font-bold text-red-600 dark:text-red-400"><?=htmlspecialchars($donor['blood_group'])?></p>
          </div>
          
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center theme-transition card-hover">
            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-calendar-alt text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Last Donation</h3>
            <p class="text-lg font-medium text-gray-700 dark:text-gray-300">
              <?= $donor['last_donation'] ? htmlspecialchars($donor['last_donation']) : 'Never' ?>
            </p>
          </div>
          
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center theme-transition card-hover">
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-heart text-green-600 dark:text-green-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Status</h3>
            <p class="text-lg font-medium <?= $donor['available'] ? 'text-green-600 dark:text-green-400' : 'text-gray-600 dark:text-gray-400' ?>">
              <?= $donor['available'] ? 'Available' : 'Not Available' ?>
            </p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-8 theme-transition">
    <div class="container mx-auto px-6 text-center">
      <p class="text-gray-400">&copy; 2023 Barisal Polytechnic Institute. All rights reserved.</p>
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

    // Toggle Switch Styling
    const availabilityCheckbox = document.getElementById('availability-checkbox');
    if (availabilityCheckbox) {
      availabilityCheckbox.addEventListener('change', function() {
        const toggleBg = this.nextElementSibling;
        const dot = toggleBg.nextElementSibling;
        
        if (this.checked) {
          toggleBg.classList.add('bg-green-500', 'border-green-500');
          toggleBg.classList.remove('bg-gray-200', 'border-gray-300', 'dark:bg-gray-700', 'dark:border-gray-600');
          dot.classList.add('translate-x-5');
        } else {
          toggleBg.classList.remove('bg-green-500', 'border-green-500');
          toggleBg.classList.add('bg-gray-200', 'border-gray-300', 'dark:bg-gray-700', 'dark:border-gray-600');
          dot.classList.remove('translate-x-5');
        }
      });

      // Initialize toggle state
      if (availabilityCheckbox.checked) {
        const toggleBg = availabilityCheckbox.nextElementSibling;
        const dot = toggleBg.nextElementSibling;
        toggleBg.classList.add('bg-green-500', 'border-green-500');
        toggleBg.classList.remove('bg-gray-200', 'border-gray-300', 'dark:bg-gray-700', 'dark:border-gray-600');
        dot.classList.add('translate-x-5');
      }
    }

    // Form validation and enhancement
    document.querySelector('form').addEventListener('submit', function(e) {
      const bloodGroup = document.querySelector('select[name="blood_group"]');
      if (bloodGroup.value === '') {
        e.preventDefault();
        bloodGroup.focus();
        bloodGroup.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        
        // Remove the error styling after 3 seconds
        setTimeout(() => {
          bloodGroup.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }, 3000);
      }
    });
  </script>
</body>
</html>