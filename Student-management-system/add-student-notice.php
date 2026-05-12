<?php
include_once 'includes/db.php';
session_start();

if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher-login.php");
    exit();
}

// Enable error reporting for debugging (optional)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize variables
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $selected_students = trim($_POST['selected_students'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if(!empty($selected_students) && !empty($title) && !empty($content)){
        // Split the comma-separated roll numbers
        $student_rolls = explode(',', $selected_students);
        
        // Remove any whitespace and empty values
        $student_rolls = array_map('trim', $student_rolls);
        $student_rolls = array_filter($student_rolls);
        
        $teacher_id = $_SESSION['teacher_id'];
        $success_count = 0;
        $error_rolls = [];
        
        // Check each roll number and insert notices
        foreach($student_rolls as $roll){
            // Roll check in database
            $stmt = $pdo->prepare("SELECT * FROM students WHERE roll=?");
            $stmt->execute([$roll]);
            $student = $stmt->fetch();

            if($student){
                // Insert notice if roll exists
                $stmt = $pdo->prepare("INSERT INTO student_notices (student_roll, title, content, teacher_id) VALUES (?, ?, ?, ?)");
                if($stmt->execute([$roll, $title, $content, $teacher_id])){
                    $success_count++;
                } else {
                    $error_rolls[] = $roll;
                }
            } else {
                $error_rolls[] = $roll;
            }
        }
        
        if($success_count > 0){
            $msg = "Notice added successfully for $success_count student(s).";
            if(!empty($error_rolls)){
                $msg .= " Failed for: " . implode(', ', $error_rolls);
            }
            header("Location: teacher-dashboard.php?msg=" . urlencode($msg));
            exit();
        } else {
            $error = "❌ None of the provided roll numbers were found in the database!";
        }
    } else {
        $error = "⚠ Please fill all fields and select at least one student";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student Notice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #ff9e00;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border: #dee2e6;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background-color: white;
            color: var(--primary);
            text-decoration: none;
            border-radius: 50px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            font-weight: 500;
            border: 1px solid var(--border);
        }

        .back-btn:hover {
            background-color: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .card {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 2rem;
        }

        .card:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .card-header h2 {
            font-size: 1.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .card-body {
            padding: 2rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-error {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-success {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-warning {
            background-color: rgba(255, 158, 0, 0.1);
            color: var(--warning);
            border-left: 4px solid var(--warning);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.875rem 1.75rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            flex: 1;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
        }

        .btn-secondary {
            background-color: white;
            color: var(--gray);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background-color: #f8f9fa;
            color: var(--dark);
        }

        .footer {
            text-align: center;
            padding: 1.5rem;
            color: var(--gray);
            font-size: 0.875rem;
            margin-top: 2rem;
        }

        /* Student Selection Styles */
        .student-selection {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .selection-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .selection-options {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .selection-option {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            background-color: var(--light);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .selection-option.active {
            background-color: var(--primary);
            color: white;
        }

        .student-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 0.75rem;
            max-height: 200px;
            overflow-y: auto;
            padding: 0.5rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .student-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 4px;
            background-color: var(--light);
            transition: var(--transition);
        }

        .student-item:hover {
            background-color: #e9ecef;
        }

        .student-item.selected {
            background-color: rgba(67, 97, 238, 0.1);
            border-left: 3px solid var(--primary);
        }

        .student-checkbox {
            cursor: pointer;
        }

        .student-roll {
            font-weight: 500;
        }

        .student-name {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .student-details {
            display: flex;
            flex-direction: column;
        }

        .student-session {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .selection-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background-color: var(--light);
            border-radius: 6px;
            margin-top: 1rem;
        }

        .search-box {
            position: relative;
            margin-bottom: 1rem;
        }

        .search-box input {
            padding-left: 2.5rem;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .loading {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
                padding: 0 1rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .selection-options {
                flex-direction: column;
            }
            
            .student-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .card-header {
                padding: 1.25rem 1.5rem;
            }
            
            .card-header h2 {
                font-size: 1.5rem;
            }
            
            .card-body {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="teacher-dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-bullhorn"></i> Send Notice to Students</h2>
            </div>
            
            <div class="card-body">
                <!-- Error Message -->
                <?php if(!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>

                <form method="post" id="noticeForm">
                    <div class="form-group">
                        <label class="form-label">Select Students</label>
                        <div class="student-selection">
                            <div class="selection-header">
                                <h3>Student Selection</h3>
                                <span class="selection-count">0 students selected</span>
                            </div>
                            
                            <div class="selection-options">
                                <div class="selection-option active" data-target="all">All Students</div>
                                <div class="selection-option" data-target="cst">CST Department</div>
                                <div class="selection-option" data-target="session22-23">Session 22-23</div>
                                <div class="selection-option" data-target="session21-22">Session 21-22</div>
                                <div class="selection-option" data-target="custom">Custom Selection</div>
                            </div>
                            
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" class="form-control" id="studentSearch" placeholder="Search students by name or roll number...">
                            </div>
                            
                            <div class="student-list" id="studentList">
                                <div class="loading">
                                    <i class="fas fa-spinner fa-spin"></i> Loading students...
                                </div>
                            </div>
                            
                            <div class="selection-summary">
                                <span id="selectedCount">0 students selected</span>
                                <button type="button" class="btn btn-secondary" id="clearSelection">
                                    <i class="fas fa-times"></i> Clear Selection
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="selected_students" id="selectedStudents">
                    </div>
                    
                    <div class="form-group">
                        <label for="title" class="form-label">Notice Title</label>
                        <input type="text" id="title" name="title" class="form-control" required placeholder="Enter notice title">
                    </div>
                    
                    <div class="form-group">
                        <label for="content" class="form-label">Notice Content</label>
                        <textarea id="content" name="content" class="form-control" required placeholder="Enter notice content..."></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i>
                        <span>This notice will be sent to all selected students. Make sure to review before sending.</span>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send to Selected Students
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='teacher-dashboard.php'">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="footer">
            <p>Teacher Portal &copy; <?php echo date('Y'); ?> | All Rights Reserved</p>
        </div>
    </div>

    <script>
        // Student data will be loaded via AJAX
        let students = [];
        let selectedStudents = [];

        // Fetch students from server
        function fetchStudents() {
            return fetch('get_students.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    students = data;
                    return students;
                })
                .catch(error => {
                    console.error('Error fetching students:', error);
                    document.getElementById('studentList').innerHTML = 
                        '<div class="alert alert-error">Error loading students. Please try again.</div>';
                    return [];
                });
        }

        // Initialize the student list
        function initializeStudentList() {
            const studentList = document.getElementById('studentList');
            
            if (students.length === 0) {
                studentList.innerHTML = '<div class="alert alert-warning">No students found in database.</div>';
                return;
            }
            
            studentList.innerHTML = '';
            
            students.forEach(student => {
                const studentItem = document.createElement('div');
                studentItem.className = 'student-item';
                studentItem.innerHTML = `
                    <input type="checkbox" class="student-checkbox" data-id="${student.id}" data-roll="${student.roll}">
                    <div class="student-details">
                        <div class="student-roll">${student.roll}</div>
                        <div class="student-name">${student.name}</div>
                        <div class="student-session">${student.department} - ${student.session}</div>
                    </div>
                `;
                studentList.appendChild(studentItem);
            });
            
            // Add event listeners to checkboxes
            document.querySelectorAll('.student-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const studentId = this.getAttribute('data-id');
                    const studentRoll = this.getAttribute('data-roll');
                    
                    if (this.checked) {
                        selectedStudents.push({id: studentId, roll: studentRoll});
                        this.closest('.student-item').classList.add('selected');
                    } else {
                        selectedStudents = selectedStudents.filter(s => s.id !== studentId);
                        this.closest('.student-item').classList.remove('selected');
                    }
                    
                    updateSelectionSummary();
                });
            });
            
            updateSelectionSummary();
        }

        // Update the selection summary
        function updateSelectionSummary() {
            const countElement = document.querySelector('.selection-count');
            const selectedCountElement = document.getElementById('selectedCount');
            const selectedStudentsInput = document.getElementById('selectedStudents');
            
            countElement.textContent = `${selectedStudents.length} students selected`;
            selectedCountElement.textContent = `${selectedStudents.length} students selected`;
            
            // Update the hidden input with selected roll numbers
            const selectedRolls = selectedStudents.map(s => s.roll);
            selectedStudentsInput.value = selectedRolls.join(',');
        }

        // Filter students based on search
        document.getElementById('studentSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const studentItems = document.querySelectorAll('.student-item');
            
            studentItems.forEach(item => {
                const roll = item.querySelector('.student-roll').textContent.toLowerCase();
                const name = item.querySelector('.student-name').textContent.toLowerCase();
                
                if (roll.includes(searchTerm) || name.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Handle selection options
        document.querySelectorAll('.selection-option').forEach(option => {
            option.addEventListener('click', function() {
                // Update active option
                document.querySelectorAll('.selection-option').forEach(opt => {
                    opt.classList.remove('active');
                });
                this.classList.add('active');
                
                const target = this.getAttribute('data-target');
                filterStudents(target);
            });
        });

        // Filter students by criteria
        function filterStudents(criteria) {
            const studentItems = document.querySelectorAll('.student-item');
            
            if (criteria === 'all') {
                studentItems.forEach(item => {
                    item.style.display = 'flex';
                });
                return;
            }
            
            studentItems.forEach(item => {
                const studentId = item.querySelector('.student-checkbox').getAttribute('data-id');
                const student = students.find(s => s.id == studentId);
                let show = false;
                
                switch(criteria) {
                    case 'cst':
                        show = student && student.department === 'CST';
                        break;
                    case 'session22-23':
                        show = student && student.session === '22-23';
                        break;
                    case 'session21-22':
                        show = student && student.session === '21-22';
                        break;
                    case 'custom':
                        show = true; // For custom selection, we don't filter
                        break;
                }
                
                item.style.display = show ? 'flex' : 'none';
            });
        }

        // Clear selection
        document.getElementById('clearSelection').addEventListener('click', function() {
            selectedStudents = [];
            document.querySelectorAll('.student-checkbox').forEach(checkbox => {
                checkbox.checked = false;
                checkbox.closest('.student-item').classList.remove('selected');
            });
            updateSelectionSummary();
        });

        // Form submission validation
        document.getElementById('noticeForm').addEventListener('submit', function(e) {
            if (selectedStudents.length === 0) {
                e.preventDefault();
                alert('Please select at least one student to send the notice to.');
                return false;
            }
            
            if (!document.getElementById('title').value.trim()) {
                e.preventDefault();
                alert('Please enter a notice title.');
                return false;
            }
            
            if (!document.getElementById('content').value.trim()) {
                e.preventDefault();
                alert('Please enter notice content.');
                return false;
            }
            
            return true;
        });

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Fetch students and then initialize the list
            fetchStudents().then(() => {
                initializeStudentList();
            });
        });
    </script>
</body>
</html>