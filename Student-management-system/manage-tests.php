<?php
// manage-tests.php
include_once 'includes/db.php';
session_start();

if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher-login.php");
    exit();
}
$teacher_id = $_SESSION['teacher_id'];
$message = "";

// get distinct departments & semesters from subjects table
$departments = $pdo->query("SELECT DISTINCT department FROM subjects ORDER BY department ASC")->fetchAll(PDO::FETCH_COLUMN);
$semesters_all = $pdo->query("SELECT DISTINCT semester FROM subjects ORDER BY semester ASC")->fetchAll(PDO::FETCH_COLUMN);

// --- Edit mode?
$edit_id = $_GET['edit'] ?? null;
$editing = false;
$edit_test = null;
if ($edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM tests WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_test = $stmt->fetch();
    if (!$edit_test) {
        $message = "<div class='alert alert-error'>Test not found.</div>";
        $edit_id = null;
    } else {
        // only creator can edit
        if ($edit_test['created_by'] != $teacher_id) {
            die("Permission denied.");
        }
        $editing = true;
    }
}

// --- Handle Save (create or update)
if (isset($_POST['save_test'])) {
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $shift = $_POST['shift'];
    $subject_id = $_POST['subject_id'];
    $title = trim($_POST['title']);
    $type = $_POST['type'];
    $dt = $_POST['date_time']; // datetime-local format: "YYYY-MM-DDTHH:MM"
    // Normalize to MySQL DATETIME
    $date_time = str_replace('T',' ',$dt) . ':00'; // add seconds

    if (empty($department) || empty($semester) || empty($shift) || empty($subject_id) || empty($title) || empty($date_time)) {
        $message = "<div class='alert alert-error'>All fields are required.</div>";
    } else {
        if (!empty($_POST['edit_id'])) {
            // update
            $edit_id_post = intval($_POST['edit_id']);
            // check ownership
            $chk = $pdo->prepare("SELECT created_by FROM tests WHERE id=?");
            $chk->execute([$edit_id_post]);
            $row = $chk->fetch();
            if (!$row || $row['created_by'] != $teacher_id) {
                $message = "<div class='alert alert-error'>Permission denied.</div>";
            } else {
                $u = $pdo->prepare("UPDATE tests SET department=?, semester=?, shift=?, subject_id=?, title=?, type=?, date_time=? WHERE id=?");
                $u->execute([$department, $semester, $shift, $subject_id, $title, $type, $date_time, $edit_id_post]);
                $message = "<div class='alert alert-success'>✅ Test updated successfully!</div>";
                header("Location: manage-tests.php"); exit;
            }
        } else {
            // insert
            $i = $pdo->prepare("INSERT INTO tests (department, semester, shift, subject_id, title, type, date_time, created_by) VALUES (?,?,?,?,?,?,?,?)");
            $i->execute([$department, $semester, $shift, $subject_id, $title, $type, $date_time, $teacher_id]);
            $message = "<div class='alert alert-success'>✅ Test created successfully!</div>";
            header("Location: manage-tests.php"); exit;
        }
    }
}

// --- Handle Delete
if (isset($_GET['delete'])) {
    $del = intval($_GET['delete']);
    // check owner
    $chk = $pdo->prepare("SELECT created_by FROM tests WHERE id=?");
    $chk->execute([$del]);
    $row = $chk->fetch();
    if ($row && $row['created_by'] == $teacher_id) {
        $pdo->prepare("DELETE FROM tests WHERE id=?")->execute([$del]);
        header("Location: manage-tests.php");
        exit;
    } else {
        $message = "<div class='alert alert-error'>Permission denied for delete.</div>";
    }
}

// --- Fetch teacher's tests (list)
$tests_list = $pdo->prepare("SELECT t.*, s.name AS subject_name FROM tests t JOIN subjects s ON t.subject_id = s.id WHERE t.created_by=? ORDER BY t.date_time ASC");
$tests_list->execute([$teacher_id]);
$tests = $tests_list->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tests</title>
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

        .btn-warning {
            background-color: var(--warning);
            color: white;
        }

        .btn-warning:hover {
            background-color: #e68a00;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .tests-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tests-table th,
        .tests-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .tests-table th {
            background-color: var(--light);
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .tests-table tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .no-data {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .test-type-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .badge-quiz {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .badge-mid {
            background-color: rgba(255, 158, 0, 0.1);
            color: var(--warning);
        }

        .badge-final {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--danger);
        }

        .badge-attendance {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .test-status {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .status-upcoming {
            color: var(--warning);
        }

        .status-completed {
            color: var(--success);
        }

        .status-ongoing {
            color: var(--primary);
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
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .tests-table {
                font-size: 0.875rem;
            }
            
            .tests-table th,
            .tests-table td {
                padding: 0.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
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
                <i class="fas fa-calendar-alt"></i> Manage Tests
            </h1>
        </div>

        <?= $message; ?>

        <!-- Create/Edit Test Card -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-plus-circle"></i> <?= $editing ? "Edit Test" : "Create New Test" ?></h2>
            </div>
            <div class="card-body">
                <form method="post" id="testForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="department" class="form-label">Department</label>
                            <select id="department" name="department" class="form-control" required>
                                <option value="">-- Select Department --</option>
                                <?php foreach($departments as $d): 
                                    $sel = ($editing && $edit_test['department']==$d)? 'selected':''; ?>
                                    <option value="<?= htmlspecialchars($d) ?>" <?= $sel; ?>><?= htmlspecialchars($d) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" name="semester" class="form-control" required>
                                <option value="">-- Select Semester --</option>
                                <?php foreach($semesters_all as $s): 
                                    $sel = ($editing && $edit_test['semester']==$s)? 'selected':''; ?>
                                    <option value="<?= htmlspecialchars($s) ?>" <?= $sel; ?>><?= htmlspecialchars($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="shift" class="form-label">Shift</label>
                            <select name="shift" id="shift" class="form-control" required>
                                <option value="Day" <?= ($editing && $edit_test['shift']=='Day')?'selected':''; ?>>Day</option>
                                <option value="Morning" <?= ($editing && $edit_test['shift']=='Morning')?'selected':''; ?>>Morning</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="subject" class="form-label">Subject</label>
                            <select id="subject" name="subject_id" class="form-control" required>
                                <option value="">-- Select Subject --</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="title" class="form-label">Test Title</label>
                            <input type="text" id="title" name="title" class="form-control" required 
                                   value="<?= $editing ? htmlspecialchars($edit_test['title']) : ''; ?>" 
                                   placeholder="Enter test title">
                        </div>

                        <div class="form-group">
                            <label for="type" class="form-label">Test Type</label>
                            <select id="type" name="type" class="form-control" required>
                                <option value="quiz-test-1" <?= ($editing && $edit_test['type']=='quiz-test-1')?'selected':''; ?>>Quiz Test 1</option>
                                <option value="quiz-test-2" <?= ($editing && $edit_test['type']=='quiz-test-2')?'selected':''; ?>>Quiz Test 2</option>
                                <option value="class-test-1" <?= ($editing && $edit_test['type']=='class-test-1')?'selected':''; ?>>Class Test 1</option>
                                <option value="class-test-2" <?= ($editing && $edit_test['type']=='class-test-2')?'selected':''; ?>>Class Test 2</option>
                                <option value="mid" <?= ($editing && $edit_test['type']=='mid')?'selected':''; ?>>Mid Term</option>
                                <option value="final" <?= ($editing && $edit_test['type']=='final')?'selected':''; ?>>Final</option>
                                <option value="attendance" <?= ($editing && $edit_test['type']=='attendance')?'selected':''; ?>>Attendance</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date_time" class="form-label">Date & Time</label>
                            <?php
                            $dtval = '';
                            if ($editing) {
                                $dt = new DateTime($edit_test['date_time']);
                                $dtval = $dt->format('Y-m-d\TH:i');
                            }
                            ?>
                            <input type="datetime-local" id="date_time" name="date_time" class="form-control" required value="<?= $dtval; ?>">
                        </div>
                    </div>

                    <?php if($editing): ?>
                        <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit_test['id']); ?>">
                    <?php endif; ?>

                    <div class="form-actions">
                        <button class="btn btn-primary" name="save_test" type="submit">
                            <i class="fas fa-save"></i> <?= $editing ? 'Update Test' : 'Create Test' ?>
                        </button>
                        <?php if($editing): ?>
                            <a class="btn btn-secondary" href="manage-tests.php">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tests List Card -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-list"></i> Your Created Tests</h2>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <?php if(empty($tests)): ?>
                        <div class="no-data">
                            <i class="fas fa-inbox"></i>
                            <p>No tests created yet. Create your first test using the form above.</p>
                        </div>
                    <?php else: ?>
                        <table class="tests-table">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Semester</th>
                                    <th>Shift</th>
                                    <th>Subject</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach($tests as $t): 
                                $now = new DateTime();
                                $testDate = new DateTime($t['date_time']);
                                $status = $testDate > $now ? 'upcoming' : 'completed';
                                $statusText = $testDate > $now ? 'Upcoming' : 'Completed';
                                
                                // Determine badge class based on test type
                                $badgeClass = 'badge-quiz';
                                if (strpos($t['type'], 'mid') !== false) $badgeClass = 'badge-mid';
                                if (strpos($t['type'], 'final') !== false) $badgeClass = 'badge-final';
                                if (strpos($t['type'], 'attendance') !== false) $badgeClass = 'badge-attendance';
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['department']); ?></td>
                                    <td><?= htmlspecialchars($t['semester']); ?></td>
                                    <td><?= htmlspecialchars($t['shift']); ?></td>
                                    <td><?= htmlspecialchars($t['subject_name']); ?></td>
                                    <td><?= htmlspecialchars($t['title']); ?></td>
                                    <td>
                                        <span class="test-type-badge <?= $badgeClass ?>">
                                            <?= htmlspecialchars($t['type']); ?>
                                        </span>
                                    </td>
                                    <td><?= date("M j, Y H:i", strtotime($t['date_time'])); ?></td>
                                    <td>
                                        <span class="test-status status-<?= $status ?>">
                                            <i class="fas fa-<?= $status === 'upcoming' ? 'clock' : 'check-circle' ?>"></i>
                                            <?= $statusText ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a class="btn btn-warning btn-sm" href="manage-tests.php?edit=<?= $t['id']; ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="btn btn-danger btn-sm" href="manage-tests.php?delete=<?= $t['id']; ?>" onclick="return confirm('Are you sure you want to delete this test?')">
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function(){
            function loadSubjects(){
                var dept = $("#department").val();
                var sem = $("#semester").val();
                if(!dept || !sem) {
                    $("#subject").html('<option value="">-- Select Subject --</option>');
                    return;
                }
                $.getJSON('get_subjects.php', {department:dept, semester:sem}, function(data){
                    var html = '<option value="">-- Select Subject --</option>';
                    $.each(data, function(i, s){
                        var selected = '';
                        <?php if($editing): ?>
                            selected = (s.id == <?= $edit_test['subject_id'] ?>) ? 'selected' : '';
                        <?php endif; ?>
                        html += '<option value="'+s.id+'" '+selected+'>'+s.name+'</option>';
                    });
                    $("#subject").html(html);
                });
            }
            
            $("#department, #semester").on('change', loadSubjects);
            
            // Initial load if editing and values present
            <?php if($editing): ?>
                loadSubjects();
            <?php endif; ?>
            
            // Form validation
            $("#testForm").on('submit', function(e) {
                const department = $("#department").val();
                const semester = $("#semester").val();
                const subject = $("#subject").val();
                const title = $("#title").val();
                const dateTime = $("#date_time").val();
                
                if (!department || !semester || !subject || !title || !dateTime) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return false;
                }
                
                // Validate date is not in the past
                const selectedDate = new Date(dateTime);
                const now = new Date();
                
                if (selectedDate < now) {
                    e.preventDefault();
                    alert('Test date and time cannot be in the past.');
                    return false;
                }
                
                return true;
            });
        });
    </script>
</body>
</html>