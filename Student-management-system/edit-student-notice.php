<?php
include_once 'includes/db.php';
session_start();

if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher-login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: teacher-dashboard.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing notice
$stmt = $pdo->prepare("SELECT * FROM student_notices WHERE id=?");
$stmt->execute([$id]);
$notice = $stmt->fetch();

if(!$notice){
    header("Location: teacher-dashboard.php?error=Notice+not+found");
    exit();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $student_roll = trim($_POST['student_roll']);
    $title = $_POST['title'];
    $content = $_POST['content'];

    if(!empty($student_roll) && !empty($title) && !empty($content)){
        // Check if roll exists in DB
        $stmt = $pdo->prepare("SELECT * FROM students WHERE roll=?");
        $stmt->execute([$student_roll]);
        $student = $stmt->fetch();

        if($student){
            // Update notice
            $stmt = $pdo->prepare("UPDATE student_notices SET student_roll=?, title=?, content=? WHERE id=?");
            $stmt->execute([$student_roll, $title, $content, $id]);
            header("Location: teacher-dashboard.php?msg=Notice+updated+successfully");
            exit();
        } else {
            $error = "Roll number not found in database!";
        }
    } else {
        $error = "Please fill all required fields";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student Notice - Teacher Portal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary: #4361ee;
    --secondary: #3f37c9;
    --success: #4cc9f0;
    --danger: #e63946;
    --warning: #f4a261;
    --light: #f8f9fa;
    --dark: #212529;
    --gray: #6c757d;
    --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
    --card-hover: 0 10px 15px rgba(0, 0, 0, 0.05), 0 4px 6px rgba(0, 0, 0, 0.05);
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
    min-height: 100vh;
    color: var(--dark);
    padding: 20px;
}

.container {
    max-width: 800px;
    margin: 0 auto;
}

.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.page-title {
    color: var(--dark);
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-title i {
    color: var(--primary);
    background: rgba(67, 97, 238, 0.1);
    padding: 12px;
    border-radius: 10px;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: white;
    color: var(--primary);
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: var(--card-shadow);
}

.back-btn:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--card-hover);
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: var(--card-shadow);
    overflow: hidden;
    margin-bottom: 30px;
}

.card-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    font-weight: 600;
    padding: 20px 25px;
    border-bottom: none;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-body {
    padding: 30px;
}

.form-label {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.required::after {
    content: "*";
    color: var(--danger);
    margin-left: 4px;
}

.form-control, .form-select {
    border: 1.5px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
}

textarea.form-control {
    min-height: 150px;
    resize: vertical;
}

.btn-submit {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(67, 97, 238, 0.2);
    color: white;
}

.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-danger {
    background: rgba(230, 57, 70, 0.1);
    color: var(--danger);
    border-left: 4px solid var(--danger);
}

.alert-success {
    background: rgba(76, 201, 240, 0.1);
    color: #1a8ca8;
    border-left: 4px solid var(--success);
}

.form-hint {
    font-size: 0.85rem;
    color: var(--gray);
    margin-top: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.student-info-card {
    background: #f8fbff;
    border: 1px solid #e1ebff;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
}

.student-info-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.student-info-header i {
    color: var(--primary);
}

.student-details {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}

.detail-item {
    display: flex;
    flex-direction: column;
}

.detail-label {
    font-size: 0.8rem;
    color: var(--gray);
    font-weight: 500;
}

.detail-value {
    font-weight: 600;
    color: var(--dark);
}

@media (max-width: 768px) {
    body {
        padding: 15px;
    }
    
    .header-section {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .student-details {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h1 class="page-title">
            <i class="fas fa-edit"></i> Edit Student Notice
        </h1>
        <a href="teacher-dashboard.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-bullhorn"></i> Update Notice Information
        </div>
        <div class="card-body">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="mb-4">
                    <label class="form-label required">
                        <i class="fas fa-id-card"></i> Student Roll Number
                    </label>
                    <input type="text" class="form-control" name="student_roll" 
                           value="<?php echo htmlspecialchars($notice['student_roll']); ?>" 
                           placeholder="Enter student roll number" required>
                    <div class="form-hint">
                        <i class="fas fa-info-circle"></i> Enter the student's roll number as registered in the system
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label required">
                        <i class="fas fa-heading"></i> Notice Title
                    </label>
                    <input type="text" class="form-control" name="title" 
                           value="<?php echo htmlspecialchars($notice['title']); ?>" 
                           placeholder="Enter notice title" required>
                    <div class="form-hint">
                        <i class="fas fa-lightbulb"></i> Make the title clear and descriptive
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label required">
                        <i class="fas fa-file-text"></i> Notice Content
                    </label>
                    <textarea class="form-control" name="content" rows="6" 
                              placeholder="Enter detailed notice content..." required><?php echo htmlspecialchars($notice['content']); ?></textarea>
                    <div class="form-hint">
                        <i class="fas fa-edit"></i> Provide complete information for the student
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <a href="teacher-dashboard.php" class="back-btn">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-check-circle"></i> Update Notice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>