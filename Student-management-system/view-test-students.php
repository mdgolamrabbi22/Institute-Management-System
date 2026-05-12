<?php
include_once 'includes/db.php';
session_start();

// Check if teacher is logged in
if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher-login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// Fetch all tests created by this teacher
$stmt = $pdo->prepare("
    SELECT t.*, s.name as subject_name
    FROM tests t
    JOIN subjects s ON t.subject_id = s.id
    WHERE t.created_by = ?
    ORDER BY t.date_time ASC
");
$stmt->execute([$teacher_id]);
$tests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Created Tests - Teacher Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary: #4361ee;
    --secondary: #3f37c9;
    --success: #4cc9f0;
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
}

.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 15px;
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
    gap: 10px;
}

.page-title i {
    color: var(--primary);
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
    padding: 18px 25px;
    border-bottom: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.card-header i {
    margin-right: 10px;
}

.badge-count {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 0.85rem;
}

.table-container {
    overflow-x: auto;
    border-radius: 0 0 12px 12px;
}

.table {
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    background-color: #f1f5fd;
    color: var(--dark);
    font-weight: 600;
    padding: 15px 12px;
    border-bottom: 1px solid #e0e0e0;
    position: sticky;
    top: 0;
    z-index: 10;
}

.table tbody td {
    padding: 15px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background-color: #f8fbff;
    transform: translateY(1px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
}

.test-type {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.type-class {
    background: #e8f5e9;
    color: #2e7d32;
}

.type-lab {
    background: #e3f2fd;
    color: #1565c0;
}

.type-final {
    background: #fff3e0;
    color: #ef6c00;
}

.btn-action {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}

.btn-edit {
    background: #fff3e0;
    color: #ef6c00;
    border: 1px solid #ffcc80;
}

.btn-edit:hover {
    background: #ef6c00;
    color: white;
}

.btn-delete {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

.btn-delete:hover {
    background: #c62828;
    color: white;
}

.no-tests {
    text-align: center;
    padding: 40px 20px;
    color: var(--gray);
}

.no-tests i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #e0e0e0;
}

.no-tests h4 {
    font-weight: 500;
    margin-bottom: 10px;
}

.department-badge {
    display: inline-block;
    padding: 4px 10px;
    background: #eef2ff;
    color: var(--primary);
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-upcoming {
    background: #e8f5e9;
    color: #2e7d32;
}

.status-ongoing {
    background: #fff3e0;
    color: #ef6c00;
}

.status-completed {
    background: #f5f5f5;
    color: #757575;
}

@media (max-width: 768px) {
    .header-section {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .table thead {
        display: none;
    }
    
    .table tbody tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 15px;
    }
    
    .table tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f5f5f5;
    }
    
    .table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: var(--gray);
    }
    
    .table tbody td:last-child {
        border-bottom: none;
        justify-content: flex-end;
        gap: 10px;
    }
}
</style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h1 class="page-title">
            <i class="fas fa-clipboard-list"></i> My Created Tests
        </h1>
        <a href="teacher-dashboard.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-list-check"></i> Test Overview</span>
            <span class="badge-count"><?= count($tests) ?> Test<?= count($tests) !== 1 ? 's' : '' ?></span>
        </div>
        <div class="card-body p-0">
            <?php if(!empty($tests)): ?>
                <div class="table-container">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Test Title</th>
                                <th>Subject</th>
                                <th>Department</th>
                                <th>Date & Time</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tests as $i => $t): 
                                $current_time = time();
                                $test_time = strtotime($t['date_time']);
                                $status_class = '';
                                
                                if ($current_time > $test_time) {
                                    $status_class = 'status-completed';
                                } else if (($test_time - $current_time) < 3600) {
                                    $status_class = 'status-ongoing';
                                } else {
                                    $status_class = 'status-upcoming';
                                }
                            ?>
                                <tr>
                                    <td data-label="#"><?= $i+1; ?></td>
                                    <td data-label="Test Title">
                                        <div class="fw-bold"><?= htmlspecialchars($t['title']); ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($t['semester']); ?> • <?= htmlspecialchars($t['shift']); ?></small>
                                    </td>
                                    <td data-label="Subject"><?= htmlspecialchars($t['subject_name']); ?></td>
                                    <td data-label="Department">
                                        <span class="department-badge"><?= htmlspecialchars($t['department']); ?></span>
                                    </td>
                                    <td data-label="Date & Time">
                                        <div><?= date("d M, Y", strtotime($t['date_time'])); ?></div>
                                        <small class="text-muted"><?= date("h:i A", strtotime($t['date_time'])); ?></small>
                                    </td>
                                    <td data-label="Type">
                                        <span class="test-type type-<?= strtolower($t['type']); ?>">
                                            <?= htmlspecialchars($t['type']); ?>
                                        </span>
                                    </td>
                                    <td data-label="Actions">
                                        <div class="d-flex gap-2">
                                            <a class="btn-action btn-edit" href="manage-tests.php?edit=<?= $t['id']; ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="btn-action btn-delete" href="manage-tests.php?delete=<?= $t['id']; ?>" onclick="return confirm('Are you sure you want to delete this test? This action cannot be undone.')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-tests">
                    <i class="fas fa-inbox"></i>
                    <h4>No Tests Created Yet</h4>
                    <p>You haven't created any tests yet. Create your first test to get started.</p>
                    <a href="create-test.php" class="back-btn mt-3">
                        <i class="fas fa-plus"></i> Create New Test
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>