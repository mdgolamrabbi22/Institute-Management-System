<?php
session_start();
require_once __DIR__ . '/includes/db.php'; // আপনার db connection

$errors = [];
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';

    // ================= Student Login =================
    if ($type === 'student') {
        $reg_no = trim($_POST['reg_no'] ?? '');
        if ($reg_no === '') {
            $errors[] = 'Registration number দিন।';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE role='student' AND reg_no=:reg LIMIT 1");
            $stmt->execute(['reg' => $reg_no]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                header("Location: blood-profile.php");
                exit;
            } else {
                $errors[] = 'এই রেজিস্ট্রেশন নম্বর নেওয়া কাউকে পাওয়া যায়নি।';
            }
        }
    }

    // ================= Teacher Login =================
    elseif ($type === 'teacher') {
        $name = trim($_POST['name'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name === '' || $password === '') {
            $errors[] = 'Name ও Password প্রদান করুন।';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE role='teacher' AND name=:name LIMIT 1");
            $stmt->execute(['name' => $name]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                header("Location: blood-profile.php");
                exit;
            } else {
                $errors[] = 'নাম/পাসওয়ার্ড মিলছে না।';
            }
        }
    }

    // ================= Student Registration =================
    elseif ($type === 'student_register') {
        $reg_no_r = trim($_POST['reg_no_r'] ?? '');
        $name_r = trim($_POST['name_r'] ?? '');
        $phone_r = trim($_POST['phone_r'] ?? '');
        if ($reg_no_r === '' || $name_r === '') {
            $errors[] = 'Reg no এবং নাম প্রদান করুন।';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE reg_no=:reg LIMIT 1");
            $stmt->execute(['reg' => $reg_no_r]);
            if ($stmt->fetch()) {
                $errors[] = 'এই রেজিস্ট্রেশন নম্বর ইতিমধ্যেই ব্যবহার করা হয়েছে।';
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (role, reg_no, name, phone) VALUES ('student', :reg, :name, :phone)");
                $stmt->execute(['reg' => $reg_no_r, 'name' => $name_r, 'phone' => $phone_r]);
                $uid = $pdo->lastInsertId();
                $_SESSION['user_id'] = $uid;
                $_SESSION['user_name'] = $name_r;
                $_SESSION['role'] = 'student';
                header("Location: blood-profile.php");
                exit;
            }
        }
    }

    // ================= Teacher Registration =================
    elseif ($type === 'teacher_register') {
        $t_name = trim($_POST['t_name'] ?? '');
        $t_phone = trim($_POST['t_phone'] ?? '');
        $t_pass = $_POST['t_pass'] ?? '';
        $t_pass2 = $_POST['t_pass2'] ?? '';

        if ($t_name === '' || $t_pass === '') {
            $errors[] = 'Teacher নাম ও পাসওয়ার্ড প্রদান করুন।';
        } elseif ($t_pass !== $t_pass2) {
            $errors[] = 'Password এবং Confirm Password মিলছে না।';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE role='teacher' AND name=:name LIMIT 1");
            $stmt->execute(['name' => $t_name]);
            if ($stmt->fetch()) {
                $errors[] = 'এই নামের একজন শিক্ষক ইতিমধ্যেই আছে।';
            } else {
                $hash = password_hash($t_pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (role, name, phone, password) VALUES ('teacher', :name, :phone, :pass)");
                $stmt->execute(['name' => $t_name, 'phone' => $t_phone, 'pass' => $hash]);
                $success_msg = 'Teacher account created successfully। লগইন করতে পারেন।';
            }
        }
    }
}
?>

<!-- below is your existing HTML (no change required) -->
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>লগইন / রেজিস্ট্রেশন - ব্লাড ডোনেশন সিস্টেম</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
      :root {
      --primary: #e74c3c;
      --primary-dark: #c0392b;
      --primary-light: rgba(231, 76, 60, 0.1);
      --secondary: #3498db;
      --secondary-dark: #2980b9;
      --light: #f8f9fa;
      --dark: #2c3e50;
      --darker: #1a252f;
      --success: #2ecc71;
      --danger: #e74c3c;
      --warning: #f39c12;
      --info: #17a2b8;
      --gray: #95a5a6;
      --gray-light: #ecf0f1;
      --border-radius: 12px;
      --border-radius-lg: 20px;
      --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      --box-shadow-dark: 0 10px 30px rgba(0, 0, 0, 0.3);
      --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      --transition-fast: all 0.2s ease;
    }

    .dark-mode {
      --light: #2c3e50;
      --dark: #f8f9fa;
      --darker: #ecf0f1;
      --gray-light: #34495e;
      --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', 'Nirmala UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      color: var(--dark);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
      transition: var(--transition);
      overflow-x: hidden;
    }

    body.dark-mode {
      background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    }

    .container {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
      animation: fadeInDown 1s ease;
    }

    .header h1 {
      color: var(--primary);
      font-size: 3rem;
      margin-bottom: 10px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
      position: relative;
      display: inline-block;
    }

    .header h1::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 4px;
      background: var(--primary);
      border-radius: 2px;
    }

    .header p {
      color: var(--dark);
      font-size: 1.2rem;
      max-width: 600px;
      margin: 20px auto 0;
      opacity: 0.8;
    }

    .theme-toggle {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--light);
      color: var(--dark);
      border: none;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      box-shadow: var(--box-shadow);
      transition: var(--transition);
      z-index: 100;
      cursor: pointer;
    }

    .theme-toggle:hover {
      transform: rotate(30deg) scale(1.1);
    }

    .tabs-container {
      background: var(--light);
      border-radius: var(--border-radius-lg);
      overflow: hidden;
      box-shadow: var(--box-shadow);
      transition: var(--transition);
      position: relative;
    }

    .tabs-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .tabs {
      display: flex;
      background: var(--light);
      overflow: hidden;
    }

    .tab {
      flex: 1;
      text-align: center;
      padding: 18px;
      background: transparent;
      border: none;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      color: var(--dark);
      position: relative;
      overflow: hidden;
    }

    .tab::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
      transition: left 0.7s ease;
    }

    .tab:hover::before {
      left: 100%;
    }

    .tab.active {
      background: var(--primary);
      color: white;
      box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);
    }

    .tab i {
      margin-right: 8px;
      font-size: 1.2rem;
    }

    .tab-content {
      display: none;
      padding: 40px;
      animation: fadeIn 0.5s ease;
    }

    .tab-content.active {
      display: block;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-group {
      margin-bottom: 25px;
      position: relative;
    }

    .form-group label {
      display: block;
      margin-bottom: 10px;
      font-weight: 600;
      color: var(--dark);
      transition: var(--transition-fast);
    }

    .form-control {
      width: 100%;
      padding: 15px 20px;
      border: 2px solid var(--gray-light);
      border-radius: var(--border-radius);
      font-size: 1rem;
      transition: var(--transition);
      background: var(--light);
      color: var(--dark);
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px var(--primary-light);
      outline: none;
      transform: translateY(-2px);
    }

    .form-control:hover {
      border-color: var(--primary);
    }

    .btn {
      display: inline-block;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      border: none;
      padding: 15px 30px;
      border-radius: var(--border-radius);
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      text-align: center;
      width: 100%;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
      transition: left 0.5s ease;
      z-index: -1;
    }

    .btn:hover::before {
      left: 0;
    }

    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .btn:active {
      transform: translateY(-1px);
    }

    .alert {
      padding: 15px 20px;
      border-radius: var(--border-radius);
      margin-bottom: 25px;
      animation: slideIn 0.5s ease;
      position: relative;
      overflow: hidden;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .alert::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 5px;
      height: 100%;
    }

    .alert-danger {
      background: rgba(231, 76, 60, 0.1);
      border: 1px solid rgba(231, 76, 60, 0.3);
      color: var(--danger);
    }

    .alert-danger::before {
      background: var(--danger);
    }

    .alert-success {
      background: rgba(46, 204, 113, 0.1);
      border: 1px solid rgba(46, 204, 113, 0.3);
      color: var(--success);
    }

    .alert-success::before {
      background: var(--success);
    }

    .form-row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .form-col {
      flex: 1;
      min-width: 200px;
    }

    .info-box {
      background: var(--primary-light);
      border-left: 4px solid var(--primary);
      padding: 20px;
      border-radius: 0 var(--border-radius) var(--border-radius) 0;
      margin-top: 30px;
      transition: var(--transition);
    }

    .info-box:hover {
      transform: translateX(5px);
    }

    .info-box p {
      margin-bottom: 0;
      color: var(--dark);
    }

    .floating-elements {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .floating-element {
      position: absolute;
      background: var(--primary-light);
      border-radius: 50%;
      animation: float 20s infinite linear;
      opacity: 0.5;
    }

    @keyframes float {
      0% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
      100% { transform: translateY(0) rotate(360deg); }
    }

    .pulse {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.7); }
      70% { box-shadow: 0 0 0 15px rgba(231, 76, 60, 0); }
      100% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 45px;
      background: none;
      border: none;
      color: var(--gray);
      cursor: pointer;
      transition: var(--transition-fast);
    }

    .password-toggle:hover {
      color: var(--primary);
    }

    @media (max-width: 768px) {
      .tabs {
        flex-direction: column;
      }
      
      .form-row {
        flex-direction: column;
      }
      
      .form-col {
        min-width: 100%;
      }
      
      .header h1 {
        font-size: 2.2rem;
      }
      
      .tab-content {
        padding: 25px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>ব্লাড ডোনেশন সিস্টেম</h1>
      <p>রক্তদাতাদের সাথে সংযুক্ত হোন এবং জীবন বাঁচান</p>
    </div>
    
    <div class="tabs">
      <button class="tab active" data-tab="student-login">ছাত্র লগইন</button>
      <button class="tab" data-tab="teacher-login">শিক্ষক লগইন</button>
      <button class="tab" data-tab="student-register">ছাত্র রেজিস্ট্রেশন</button>
      <button class="tab" data-tab="teacher-register">শিক্ষক রেজিস্ট্রেশন</button>
    </div>
    
    <!-- Student Login Form -->
    <div class="tab-content active" id="student-login">
      <h2>ছাত্র লগইন</h2>
      <p>আপনার রেজিস্ট্রেশন নম্বর ব্যবহার করে লগইন করুন</p>
      
      <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul>
            <?php foreach($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      
      <?php if($success_msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_msg) ?></div>
      <?php endif; ?>
      
      <form method="post" action="">
        <input type="hidden" name="type" value="student">
        <div class="form-group">
          <label for="reg_no">রেজিস্ট্রেশন নম্বর</label>
          <input type="text" class="form-control" id="reg_no" name="reg_no" placeholder="আপনার রেজিস্ট্রেশন নম্বর লিখুন" required>
        </div>
        <button type="submit" class="btn">লগইন করুন</button>
      </form>
      
      <div class="info-box">
        <p>আপনি নতুন হলে, উপরের <strong>ছাত্র রেজিস্ট্রেশন</strong> ট্যাবে ক্লিক করে অ্যাকাউন্ট তৈরি করুন।</p>
      </div>
    </div>
    
    <!-- Teacher Login Form -->
    <div class="tab-content" id="teacher-login">
      <h2>শিক্ষক লগইন</h2>
      <p>আপনার নাম এবং পাসওয়ার্ড ব্যবহার করে লগইন করুন</p>
      
      <form method="post" action="">
        <input type="hidden" name="type" value="teacher">
        <div class="form-group">
          <label for="name">নাম</label>
          <input type="text" class="form-control" id="name" name="name" placeholder="আপনার নাম লিখুন" required>
        </div>
        <div class="form-group">
          <label for="password">পাসওয়ার্ড</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="আপনার পাসওয়ার্ড লিখুন" required>
        </div>
        <button type="submit" class="btn">লগইন করুন</button>
      </form>
      
      <div class="info-box">
        <p>শিক্ষক অ্যাকাউন্ট তৈরি করতে নিচের শিক্ষক রেজিস্ট্রেশন ব্যবহার করুন বা admin এর মাধ্যমে অ্যাকাউন্ট তৈরি করান।</p>
      </div>
    </div>
    
    <!-- Student Registration Form -->
    <div class="tab-content" id="student-register">
      <h2>ছাত্র রেজিস্ট্রেশন</h2>
      <p>নতুন অ্যাকাউন্ট তৈরি করতে নিচের তথ্য দিন</p>
      
      <form method="post" action="">
        <input type="hidden" name="type" value="student_register">
        <div class="form-row">
          <div class="form-col">
            <div class="form-group">
              <label for="reg_no_r">রেজিস্ট্রেশন নম্বর</label>
              <input type="text" class="form-control" id="reg_no_r" name="reg_no_r" placeholder="আপনার রেজিস্ট্রেশন নম্বর" required>
            </div>
          </div>
          <div class="form-col">
            <div class="form-group">
              <label for="name_r">পূর্ণ নাম</label>
              <input type="text" class="form-control" id="name_r" name="name_r" placeholder="আপনার পূর্ণ নাম" required>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label for="phone_r">ফোন নম্বর (ঐচ্ছিক)</label>
          <input type="text" class="form-control" id="phone_r" name="phone_r" placeholder="আপনার ফোন নম্বর">
        </div>
        <button type="submit" class="btn">রেজিস্টার করুন এবং চালিয়ে যান</button>
      </form>
    </div>

    <!-- Teacher Registration Form -->
    <div class="tab-content" id="teacher-register">
      <h2>শিক্ষক রেজিস্ট্রেশন</h2>
      <p>শিক্ষক যদি নিজেদের অ্যাকাউন্ট তৈরি করতে চান, নিচে ফর্ম পূরণ করুন</p>
      <form method="post" action="">
        <input type="hidden" name="type" value="teacher_register">
        <div class="form-group">
          <label for="t_name">নাম</label>
          <input type="text" class="form-control" id="t_name" name="t_name" required>
        </div>
        <div class="form-group">
          <label for="t_phone">ফোন (ঐচ্ছিক)</label>
          <input type="text" class="form-control" id="t_phone" name="t_phone">
        </div>
        <div class="form-row">
          <div class="form-col">
            <div class="form-group">
              <label for="t_pass">Password</label>
              <input type="password" class="form-control" id="t_pass" name="t_pass" required>
            </div>
          </div>
          <div class="form-col">
            <div class="form-group">
              <label for="t_pass2">Confirm Password</label>
              <input type="password" class="form-control" id="t_pass2" name="t_pass2" required>
            </div>
          </div>
        </div>
        <button type="submit" class="btn">শিক্ষক রেজিস্টার করুন</button>
      </form>
    </div>

  </div>

  <script>
    // Tab functionality (keeps your existing script)
     // Tab functionality
    document.addEventListener('DOMContentLoaded', function() {
      const tabs = document.querySelectorAll('.tab');
      const tabContents = document.querySelectorAll('.tab-content');
      
      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          // Remove active class from all tabs and contents
          tabs.forEach(t => t.classList.remove('active'));
          tabContents.forEach(c => c.classList.remove('active'));
          
          // Add active class to clicked tab and corresponding content
          tab.classList.add('active');
          const tabId = tab.getAttribute('data-tab');
          document.getElementById(tabId).classList.add('active');
        });
      });

      // Theme Toggle
      const themeToggle = document.getElementById('themeToggle');
      themeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        if (document.body.classList.contains('dark-mode')) {
          themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
          themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
      });

      // Password Toggle
      const togglePassword = document.getElementById('togglePassword');
      const password = document.getElementById('password');
      
      if (togglePassword) {
        togglePassword.addEventListener('click', function () {
          const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
          password.setAttribute('type', type);
          this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
      }

      // Additional password toggles for teacher registration
      const togglePassword1 = document.getElementById('togglePassword1');
      const password1 = document.getElementById('t_pass');
      
      if (togglePassword1) {
        togglePassword1.addEventListener('click', function () {
          const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
          password1.setAttribute('type', type);
          this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
      }

      const togglePassword2 = document.getElementById('togglePassword2');
      const password2 = document.getElementById('t_pass2');
      
      if (togglePassword2) {
        togglePassword2.addEventListener('click', function () {
          const type = password2.getAttribute('type') === 'password' ? 'text' : 'password';
          password2.setAttribute('type', type);
          this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
      }
    });

  </script>
</body>
</html>
