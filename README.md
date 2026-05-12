# 🎓 Institute Management System
### Barisal Polytechnic Institute — Web Portal (BPI Portal)

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?style=flat-square&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap)
![Tailwind](https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=flat-square&logo=tailwindcss)
![Ajax](https://img.shields.io/badge/Ajax-jQuery-0769AD?style=flat-square&logo=jquery)

---

## 📌 প্রজেক্ট সম্পর্কে

**BPI Portal** হলো Barisal Polytechnic Institute-এর জন্য তৈরি একটি সম্পূর্ণ ওয়েব-ভিত্তিক ম্যানেজমেন্ট সিস্টেম। এখানে Admin, Teacher এবং Student — তিনটি আলাদা role-based dashboard রয়েছে। PDO দিয়ে secure database operation এবং session-based authentication নিশ্চিত করা হয়েছে।

---

## ✨ মূল ফিচারসমূহ

### 👤 Role-Based Access
| Role | ক্ষমতা |
|------|---------|
| **Admin** | সব কিছু manage করতে পারেন — teachers, students, departments, marks, notices |
| **Teacher** | নিজের class এর marks দিতে ও notice দিতে পারেন |
| **Student** | নিজের result, notice ও academic তথ্য দেখতে পারেন |

### 🔑 Admin Features
- Teacher ও Student registration approve/reject করা
- Department ও Semester management
- Marks যোগ ও সম্পাদনা করা
- Notice board পরিচালনা
- Academic session management
- সকল ছাত্র-শিক্ষকের তথ্য দেখা

### 📚 Academic Module
- Department-wise student list
- Semester-based marks entry
- Result publish ও view
- Subject management

### 🩸 Blood Donor Registry (Unique Feature)
- Blood group অনুযায়ী donor register করা
- Blood group দিয়ে donor search করা
- Donor profile management

### 🔧 Technical Implementation
- **PDO** দিয়ে prepared statements (SQL injection প্রতিরোধ)
- **PDO Transaction** (rollback support)
- **Session-based** authentication
- **Ajax** দিয়ে real-time student fetch
- **Image upload** support (teacher/student photo)
- Responsive design (Mobile + Desktop)

---

## 🗂️ প্রজেক্ট স্ট্রাকচার

```
Student-management-system/
├── index.php                  # Home / Landing page
├── admin_login.php            # Admin login
├── admin_dashboard.php        # Admin control panel
├── teacher_register.php       # Teacher registration
├── teacher-login.php          # Teacher login
├── teacher-dashboard.php      # Teacher panel
├── student_register.php       # Student registration
├── student-login.php          # Student login
├── student-dashboard.php      # Student panel
├── department.php             # Department management
├── academic.php               # Academic session management
├── add-marks.php              # Marks entry
├── edit-mark.php              # Marks editing
├── manage-tests.php           # Test/exam management
├── notice.php                 # Notice board
├── blood-index.php            # Blood donor registry (home)
├── blood-login.php            # Blood donor login
├── blood-profile.php          # Donor profile
├── students.php               # Student list (admin)
├── teachers.php               # Teacher list (admin)
├── view-student.php           # Individual student profile
├── fetch_students.php         # Ajax — student data fetch
├── get_students.php           # Ajax — student dropdown
├── get_subjects.php           # Ajax — subject dropdown
├── includes/
│   ├── db.php                 # PDO database connection
│   ├── header.php             # Common header
│   └── footer.php             # Common footer
├── assets/
│   ├── css/                   # Custom stylesheets
│   └── js/                    # JavaScript files
└── Images/                    # Uploaded photos & UI images
```

---

## ⚙️ ইনস্টলেশন

### Requirements
- PHP >= 7.4
- MySQL >= 5.7
- Apache / XAMPP / WAMP

### ধাপ ১ — প্রজেক্ট কপি করো
```bash
# XAMPP ব্যবহার করলে:
cp -r Student-management-system/ C:/xampp/htdocs/sms/
```

### ধাপ ২ — Database তৈরি করো
```sql
CREATE DATABASE my_db;
USE my_db;
-- SQL import করো (যদি .sql file থাকে)
```

### ধাপ ৩ — DB Connection আপডেট করো
`includes/db.php` ফাইল খুলে নিজের credentials দাও:
```php
$host = 'localhost';
$db   = 'my_db';       // তোমার database নাম
$user = 'root';         // তোমার username
$pass = '';             // তোমার password
```

### ধাপ ৪ — Browser-এ রান করো
```
http://localhost/sms/
```

---

## 🔐 Default Login

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | (database এ set করো) |
| Teacher | registration করে admin approval |
| Student | registration করে admin approval |

---

## 🛠️ Technologies Used

| Technology | কী কাজে লেগেছে |
|------------|----------------|
| PHP 8.x | Backend logic, session management |
| PDO | Secure database queries |
| MySQL | Data storage |
| Tailwind CSS | Responsive UI design |
| Bootstrap 5 | UI components |
| jQuery + Ajax | Real-time data fetch |
| Font Awesome | Icons |

---

## 👨‍💻 Developer Md Golam Rabbi

**Institution:** Barisal Polytechnic Institute  
**Project Type:** Diploma Final Year Project  
**Domain:** Full-Stack Web Development
