<?php
include_once 'includes/db.php';
session_start();
if(!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

$subject_id = $_GET['subject_id'] ?? '';
$roll = $_GET['roll'] ?? '';

if(!$subject_id || !$roll) die("⚠ Invalid request");

// Fetch subject name
$stmt = $pdo->prepare("SELECT name FROM subjects WHERE id=?");
$stmt->execute([$subject_id]);
$subject = $stmt->fetchColumn();

// Fetch student info for back button and display
$stmt_student = $pdo->prepare("SELECT name, department, semester FROM students WHERE roll=? LIMIT 1");
$stmt_student->execute([$roll]);
$student_info = $stmt_student->fetch(PDO::FETCH_ASSOC);

// Test types
$test_types = ['quiz-test-1','quiz-test-2','class-test-1','class-test-2','mid','attendance'];

// Fetch existing marks
$stmt_marks = $pdo->prepare("SELECT * FROM marks WHERE roll=? AND subject_id=? ORDER BY test_type ASC");
$stmt_marks->execute([$roll,$subject_id]);
$marks_data = [];
while($m = $stmt_marks->fetch(PDO::FETCH_ASSOC)){
    $marks_data[$m['test_type']] = ['obtain'=>$m['obtain'],'total'=>$m['total'],'id'=>$m['id']];
}

// Update marks
$message = "";
if(isset($_POST['update_all'])){
    foreach($test_types as $tt){
        $obtain = $_POST['obtain'][$tt];
        $total  = $_POST['total'][$tt];
        if(isset($marks_data[$tt])){
            $stmt = $pdo->prepare("UPDATE marks SET obtain=?, total=? WHERE id=?");
            $stmt->execute([$obtain,$total,$marks_data[$tt]['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO marks (roll, department, semester, subject_id, test_type, obtain, total)
                                   VALUES (?,?,?,?,?,?,?)");
            // fetch department, semester from students table
            $stmt_student = $pdo->prepare("SELECT department, semester FROM students WHERE roll=? LIMIT 1");
            $stmt_student->execute([$roll]);
            $stu = $stmt_student->fetch(PDO::FETCH_ASSOC);
            $stmt->execute([$roll, $stu['department'], $stu['semester'], $subject_id, $tt, $obtain, $total]);
        }
    }
    $message = "<div class='alert alert-success'>✅ Marks Updated Successfully!</div>";
    // refresh marks_data
    $stmt_marks->execute([$roll,$subject_id]);
    $marks_data = [];
    while($m = $stmt_marks->fetch(PDO::FETCH_ASSOC)){
        $marks_data[$m['test_type']] = ['obtain'=>$m['obtain'],'total'=>$m['total'],'id'=>$m['id']];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Marks - <?= htmlspecialchars($subject); ?></title>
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
            max-width: 1000px;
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

        .student-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .info-card {
            background-color: var(--light);
            border-radius: 8px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-size: 0.875rem;
            color: var(--gray);
            font-weight: 500;
        }

        .info-value {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--dark);
        }

        .test-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .test-input-group {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1rem;
            background-color: var(--light);
            transition: var(--transition);
        }

        .test-input-group:hover {
            border-color: var(--primary);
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
            align-items: center;
        }

        .input-row input {
            flex: 1;
            text-align: center;
        }

        .input-divider {
            color: var(--gray);
            font-weight: 600;
        }

        .total-score {
            text-align: center;
            margin-top: 1.5rem;
            padding: 1rem;
            background-color: var(--light);
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .total-score-label {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 0.25rem;
        }

        .total-score-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .percentage {
            font-size: 0.875rem;
            color: var(--gray);
            margin-top: 0.25rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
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
            
            .student-info {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .card-header h2 {
                font-size: 1.25rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .input-row {
                flex-direction: column;
            }
            
            .input-divider {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="add-marks.php?department=<?= urlencode($student_info['department']); ?>&semester=<?= urlencode($student_info['semester']); ?>&subject_id=<?= $subject_id; ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Marks
            </a>
            <h1 class="page-title">
                <i class="fas fa-edit"></i> Edit Student Marks
            </h1>
        </div>

        <?= $message; ?>

        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-user-graduate"></i> Student Information</h2>
            </div>
            <div class="card-body">
                <div class="student-info">
                    <div class="info-card">
                        <span class="info-label">Roll Number</span>
                        <span class="info-value"><?= htmlspecialchars($roll); ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">Student Name</span>
                        <span class="info-value"><?= htmlspecialchars($student_info['name'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">Department</span>
                        <span class="info-value"><?= htmlspecialchars($student_info['department'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">Semester</span>
                        <span class="info-value"><?= htmlspecialchars($student_info['semester'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">Subject</span>
                        <span class="info-value"><?= htmlspecialchars($subject); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-chart-bar"></i> Edit Test Scores</h2>
            </div>
            <div class="card-body">
                <form method="post" id="marksForm">
                    <div class="test-type-grid">
                        <?php foreach($test_types as $tt): 
                            $obtain = $marks_data[$tt]['obtain'] ?? 0;
                            $total  = $marks_data[$tt]['total'] ?? 0;
                            $percentage = $total > 0 ? round(($obtain / $total) * 100, 2) : 0;
                        ?>
                        <div class="test-input-group">
                            <label><?= str_replace('-', ' ', $tt) ?></label>
                            <div class="input-row">
                                <input type="number" step="0.01" name="obtain[<?= $tt ?>]" value="<?= $obtain ?>" class="form-control" placeholder="Obtain" min="0" required>
                                <span class="input-divider">/</span>
                                <input type="number" step="0.01" name="total[<?= $tt ?>]" value="<?= $total ?>" class="form-control" placeholder="Total" min="0" required>
                            </div>
                            <?php if($total > 0): ?>
                            <div class="percentage" style="margin-top: 0.5rem; text-align: center;">
                                <?= $percentage ?>%
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Total Score Calculation -->
                    <div class="total-score">
                        <div class="total-score-label">Total Score</div>
                        <div class="total-score-value" id="totalObtain">0</div>
                        <div class="input-divider">/</div>
                        <div class="total-score-value" id="totalMax">0</div>
                        <div class="percentage" id="totalPercentage">0%</div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                        <button type="submit" name="update_all" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update All Marks
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Calculate and update total scores
        function calculateTotals() {
            let totalObtain = 0;
            let totalMax = 0;
            
            const testTypes = <?= json_encode($test_types) ?>;
            
            testTypes.forEach(testType => {
                const obtainInput = document.querySelector(`input[name="obtain[${testType}]"]`);
                const totalInput = document.querySelector(`input[name="total[${testType}]"]`);
                
                const obtain = parseFloat(obtainInput.value) || 0;
                const total = parseFloat(totalInput.value) || 0;
                
                totalObtain += obtain;
                totalMax += total;
            });
            
            document.getElementById('totalObtain').textContent = totalObtain.toFixed(2);
            document.getElementById('totalMax').textContent = totalMax.toFixed(2);
            
            const percentage = totalMax > 0 ? (totalObtain / totalMax * 100).toFixed(2) : 0;
            document.getElementById('totalPercentage').textContent = percentage + '%';
            
            // Color code based on percentage
            const percentageElement = document.getElementById('totalPercentage');
            if (percentage >= 80) {
                percentageElement.style.color = '#4cc9f0';
            } else if (percentage >= 60) {
                percentageElement.style.color = '#ff9e00';
            } else if (percentage >= 40) {
                percentageElement.style.color = '#f72585';
            } else {
                percentageElement.style.color = '#dc3545';
            }
        }
        
        // Validate that obtain doesn't exceed total
        function validateInputs() {
            let isValid = true;
            const testTypes = <?= json_encode($test_types) ?>;
            
            testTypes.forEach(testType => {
                const obtainInput = document.querySelector(`input[name="obtain[${testType}]"]`);
                const totalInput = document.querySelector(`input[name="total[${testType}]"]`);
                
                const obtain = parseFloat(obtainInput.value) || 0;
                const total = parseFloat(totalInput.value) || 0;
                
                if (obtain > total) {
                    obtainInput.style.borderColor = 'var(--danger)';
                    totalInput.style.borderColor = 'var(--danger)';
                    isValid = false;
                } else {
                    obtainInput.style.borderColor = '';
                    totalInput.style.borderColor = '';
                }
            });
            
            return isValid;
        }
        
        // Reset form to original values
        function resetForm() {
            if (confirm('Are you sure you want to reset all changes?')) {
                document.getElementById('marksForm').reset();
                calculateTotals();
            }
        }
        
        // Add event listeners for real-time calculation
        document.addEventListener('DOMContentLoaded', function() {
            // Calculate initial totals
            calculateTotals();
            
            // Add input event listeners to all obtain and total fields
            const inputs = document.querySelectorAll('input[name^="obtain"], input[name^="total"]');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    calculateTotals();
                    validateInputs();
                });
                
                input.addEventListener('blur', function() {
                    validateInputs();
                });
            });
            
            // Form submission validation
            document.getElementById('marksForm').addEventListener('submit', function(e) {
                if (!validateInputs()) {
                    e.preventDefault();
                    alert('Some "Obtain" marks exceed "Total" marks. Please correct them before saving.');
                    return false;
                }
                
                return true;
            });
        });
    </script>
</body>
</html>