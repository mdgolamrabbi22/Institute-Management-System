<?php
include_once 'includes/db.php';
session_start();
if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

$message = "";

// GET params
$department = $_GET['department'] ?? '';
$semester   = $_GET['semester'] ?? '';
$subject_id = $_GET['subject_id'] ?? '';

if(!$department || !$semester || !$subject_id){
    die("⚠ Invalid access. Please select department, semester, and subject first.");
}

// Fetch subject name
$stmt = $pdo->prepare("SELECT name FROM subjects WHERE id=?");
$stmt->execute([$subject_id]);
$subject = $stmt->fetchColumn();

// Test types
$test_types = ['quiz-test-1','quiz-test-2','class-test-1','class-test-2','mid','attendance'];

// ------------------ Delete Marks -------------------
if(isset($_GET['delete_roll'])){
    $del_roll = $_GET['delete_roll'];
    $stmt_del = $pdo->prepare("DELETE FROM marks WHERE roll=? AND department=? AND semester=? AND subject_id=?");
    $stmt_del->execute([$del_roll,$department,$semester,$subject_id]);
    $message = "<div class='alert alert-success'>✅ All marks for roll $del_roll have been deleted!</div>";
}

// ------------------ Insert/Update Marks -------------------
if(isset($_POST['save_all'])){
    $roll = $_POST['roll'];
    $obtains = $_POST['obtain'];
    $totals  = $_POST['total'];

    // Check student exists
    $check = $pdo->prepare("SELECT * FROM students WHERE roll=? AND department=? AND semester=?");
    $check->execute([$roll, $department, $semester]);

    if($check->rowCount() == 0){
        $message = "<div class='alert alert-error'>⚠ Student not found in this department/semester!</div>";
    } else {
        foreach($test_types as $tt){
            $obtain = isset($obtains[$tt]) ? $obtains[$tt] : 0;
            $total  = isset($totals[$tt]) ? $totals[$tt] : 0;

            // Check if mark exists
            $stmt_check = $pdo->prepare("SELECT id FROM marks WHERE roll=? AND department=? AND semester=? AND subject_id=? AND test_type=?");
            $stmt_check->execute([$roll,$department,$semester,$subject_id,$tt]);

            if($stmt_check->rowCount() > 0){
                $id = $stmt_check->fetchColumn();
                $stmt_update = $pdo->prepare("UPDATE marks SET obtain=?, total=? WHERE id=?");
                $stmt_update->execute([$obtain,$total,$id]);
            } else {
                $stmt_insert = $pdo->prepare("INSERT INTO marks (roll, department, semester, subject_id, test_type, obtain, total) VALUES (?,?,?,?,?,?,?)");
                $stmt_insert->execute([$roll,$department,$semester,$subject_id,$tt,$obtain,$total]);
            }
        }
        $message = "<div class='alert alert-success'>✅ Marks Saved Successfully!</div>";
    }
}

// ------------------ Fetch All Marks -------------------
$searchRoll = $_POST['search_roll'] ?? '';
$sql = "SELECT * FROM marks WHERE department=? AND semester=? AND subject_id=?";
$params = [$department, $semester, $subject_id];

if($searchRoll){
    $sql .= " AND roll LIKE ?";
    $params[] = "%$searchRoll%";
}

$sql .= " ORDER BY roll ASC";
$stmt_marks = $pdo->prepare($sql);
$stmt_marks->execute($params);
$all_marks = $stmt_marks->fetchAll(PDO::FETCH_ASSOC);

// Pivot array
$pivot = [];
foreach($all_marks as $m){
    $pivot[$m['roll']][$m['test_type']] = ['obtain'=>$m['obtain'],'total'=>$m['total'],'id'=>$m['id']];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Marks - <?= htmlspecialchars($subject); ?></title>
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
            padding: 1rem;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background-color: white;
            color: var(--primary);
            text-decoration: none;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            font-weight: 500;
            border: 1px solid var(--border);
        }

        .back-btn:hover {
            background-color: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .page-title {
            color: var(--dark);
            font-size: 1.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.25rem 1.5rem;
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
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
            padding: 0.75rem 1rem;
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

        .btn {
            padding: 0.75rem 1.5rem;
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

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #e01e6e;
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #3ab3d6;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .marks-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .marks-table th,
        .marks-table td {
            padding: 0.75rem;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .marks-table th {
            background-color: var(--light);
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .marks-table tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .test-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .test-input-group {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1rem;
            background-color: var(--light);
        }

        .test-input-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--dark);
            text-transform: capitalize;
        }

        .input-row {
            display: flex;
            gap: 0.5rem;
        }

        .input-row input {
            flex: 1;
            text-align: center;
        }

        .search-container {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .search-container input {
            flex: 1;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .no-data {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
        }

        .subject-info {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .info-badge {
            background-color: var(--light);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0.5rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .test-type-grid {
                grid-template-columns: 1fr;
            }
            
            .subject-info {
                flex-direction: column;
            }
            
            .marks-table {
                font-size: 0.875rem;
            }
            
            .marks-table th,
            .marks-table td {
                padding: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .card-header h2 {
                font-size: 1.25rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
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
            <h1 class="page-title">
                <i class="fas fa-chart-line"></i> Manage Student Marks
            </h1>
        </div>

        <?= $message; ?>

        <div class="subject-info">
            <div class="info-badge">
                <i class="fas fa-book"></i> Subject: <?= htmlspecialchars($subject); ?>
            </div>
            <div class="info-badge">
                <i class="fas fa-building"></i> Department: <?= htmlspecialchars($department); ?>
            </div>
            <div class="info-badge">
                <i class="fas fa-calendar-alt"></i> Semester: <?= htmlspecialchars($semester); ?>
            </div>
        </div>

        <!-- Add Marks Card -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-plus-circle"></i> Add/Update Student Marks</h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label for="roll" class="form-label">Student Roll Number</label>
                        <input type="text" id="roll" name="roll" class="form-control" required placeholder="Enter student roll number">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Test Scores</label>
                        <div class="test-type-grid">
                            <?php foreach($test_types as $tt): ?>
                            <div class="test-input-group">
                                <label><?= str_replace('-', ' ', $tt) ?></label>
                                <div class="input-row">
                                    <input type="number" step="0.01" name="obtain[<?= $tt ?>]" value="0" class="form-control" placeholder="Obtain" required>
                                    <span style="display: flex; align-items: center;">/</span>
                                    <input type="number" step="0.01" name="total[<?= $tt ?>]" value="0" class="form-control" placeholder="Total" required>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" name="save_all" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save All Marks
                    </button>
                </form>
            </div>
        </div>

        <!-- Search and Marks Table Card -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-list"></i> Student Marks Records</h2>
            </div>
            <div class="card-body">
                <form method="post" class="search-container">
                    <input type="text" name="search_roll" class="form-control" placeholder="Search by Roll Number" value="<?= htmlspecialchars($searchRoll); ?>">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>

                <div class="table-container">
                    <?php if(empty($pivot)): ?>
                        <div class="no-data">
                            <i class="fas fa-inbox"></i>
                            <p>No marks records found for this subject.</p>
                        </div>
                    <?php else: ?>
                        <table class="marks-table">
                            <thead>
                                <tr>
                                    <th>Roll No</th>
                                    <?php foreach($test_types as $tt): ?>
                                        <th><?= ucwords(str_replace('-', ' ', $tt)) ?></th>
                                    <?php endforeach; ?>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($pivot as $roll=>$tests): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($roll); ?></strong></td>
                                    <?php foreach($test_types as $tt): ?>
                                        <?php if(isset($tests[$tt])): ?>
                                            <td><?= $tests[$tt]['obtain']; ?>/<?= $tests[$tt]['total']; ?></td>
                                        <?php else: ?>
                                            <td>-</td>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <td>
                                        <div class="action-buttons">
                                            <a class="btn btn-success btn-sm" href="edit-mark.php?roll=<?= urlencode($roll); ?>&subject_id=<?= $subject_id; ?>&department=<?= urlencode($department); ?>&semester=<?= urlencode($semester); ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="btn btn-danger btn-sm" href="add-marks.php?department=<?= urlencode($department); ?>&semester=<?= urlencode($semester); ?>&subject_id=<?= $subject_id; ?>&delete_roll=<?= urlencode($roll); ?>" onclick="return confirm('Are you sure you want to delete all marks for this student?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Focus on roll input when page loads
            document.getElementById('roll').focus();
            
            // Add confirmation for delete actions
            const deleteButtons = document.querySelectorAll('.btn-danger');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete all marks for this student?')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Auto-calculate percentages or highlight high scores
            const obtainInputs = document.querySelectorAll('input[name^="obtain"]');
            const totalInputs = document.querySelectorAll('input[name^="total"]');
            
            // Validate that obtain doesn't exceed total
            obtainInputs.forEach(input => {
                input.addEventListener('blur', function() {
                    const name = this.name;
                    const testType = name.match(/\[(.*)\]/)[1];
                    const totalInput = document.querySelector(`input[name="total[${testType}]"]`);
                    
                    if (parseFloat(this.value) > parseFloat(totalInput.value)) {
                        this.style.borderColor = 'var(--danger)';
                        totalInput.style.borderColor = 'var(--danger)';
                    } else {
                        this.style.borderColor = '';
                        totalInput.style.borderColor = '';
                    }
                });
            });
        });
    </script>
</body>
</html>