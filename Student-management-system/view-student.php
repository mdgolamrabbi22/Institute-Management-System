<?php
include_once 'includes/db.php';
session_start();

// Check login
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

// Get search parameters
$searchRoll = "";
$searchName = "";
$searchDept = "";

if (isset($_POST['search'])) {
    $searchRoll = $_POST['roll'] ?? "";
    $searchName = $_POST['name'] ?? "";
    $searchDept = $_POST['department'] ?? "";

    // Build dynamic query
    $sql = "SELECT * FROM students WHERE 1=1";
    $params = [];

    if (!empty($searchRoll)) {
        $sql .= " AND roll LIKE ?";
        $params[] = "%$searchRoll%";
    }

    if (!empty($searchName)) {
        $sql .= " AND name LIKE ?";
        $params[] = "%$searchName%";
    }

    if (!empty($searchDept)) {
        $sql .= " AND department = ?";
        $params[] = $searchDept;
    }

    $sql .= " ORDER BY roll ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY roll ASC");
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique departments for filter dropdown
$deptStmt = $pdo->query("SELECT DISTINCT department FROM students ORDER BY department");
$departments = $deptStmt->fetchAll(PDO::FETCH_COLUMN);

// Quick function to safely retrieve student ID/Roll for links
function getStudentIdentifier($student)
{
    if (isset($student['id']) && !empty($student['id'])) {
        return $student['id'];
    }
    return $student['roll'] ?? 'unknown';
}

?>
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #6c757d;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --white: #ffffff;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --radius: 12px;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding-bottom: 2rem;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }

        .card-custom {
            background: var(--white);
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-top: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .card-header-custom {
            background: linear-gradient(120deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 1.5rem;
            border-bottom: none;
        }

        .card-header-custom h2 {
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: 500;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.2s;
            padding: 8px 16px;
            border-radius: 8px;
            background: rgba(67, 97, 238, 0.1);
        }

        .back-btn:hover {
            color: var(--primary-dark);
            background: rgba(67, 97, 238, 0.15);
            transform: translateX(-3px);
        }

        .search-section {
            background: var(--light);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .search-bar input,
        .search-bar select {
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 15px;
            border: 1px solid var(--light-gray);
            transition: all 0.3s;
        }

        .search-bar input:focus,
        .search-bar select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .btn-outline-secondary {
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 500;
        }

        .table-responsive {
            border-radius: var(--radius);
            overflow: hidden;
        }

        .table thead {
            background: linear-gradient(120deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .table thead th {
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }

        .table tbody tr {
            transition: all 0.3s;
            border-bottom: 1px solid var(--light-gray);
        }

        .table tbody tr:hover {
            background: rgba(67, 97, 238, 0.05);
            transform: scale(1.002);
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
            color: var(--dark);
            padding: 1rem;
            border: none;
        }

        .student-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light-gray);
            transition: all 0.3s;
        }

        .student-img:hover {
            border-color: var(--primary);
            transform: scale(1.1);
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-primary {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .badge-secondary {
            background: rgba(108, 117, 125, 0.1);
            color: var(--secondary);
        }

        .alert-custom {
            border-radius: var(--radius);
            padding: 1.5rem;
            font-size: 15px;
            font-weight: 500;
            border: none;
        }

        .stats-card {
            background: white;
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
            text-align: center;
            transition: all 0.3s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stats-label {
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 500;
        }

        .action-buttons .btn {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
            margin: 2px;
        }

        /* Live Search Highlight */
        .highlight {
            background-color: #fff3cd !important;
            font-weight: 600;
        }

        /* Modal Styles */
        .modal-header {
            background: linear-gradient(120deg, var(--primary), var(--primary-dark));
            color: white;
            border-bottom: none;
            padding: 1.5rem;
        }

        .modal-content {
            border-radius: var(--radius);
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .modal-body {
            padding: 2rem;
        }

        .student-detail-img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid #f1f4f9;
            margin: 0 auto 1.5rem;
            display: block;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .student-info-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(67, 97, 238, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--primary);
            font-size: 16px;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 500;
            color: var(--dark);
        }

        .modal-footer {
            border-top: 1px solid var(--light-gray);
            padding: 1rem 1.5rem;
        }

        /* Export Dropdown */
        .export-dropdown .dropdown-menu {
            min-width: 200px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-header-custom h2 {
                font-size: 1.5rem;
            }

            .table thead {
                display: none;
            }

            .table,
            .table tbody,
            .table tr,
            .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 15px;
                border: 1px solid var(--light-gray);
                border-radius: var(--radius);
                background: var(--white);
                padding: 15px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                font-size: 14px;
                border-bottom: 1px solid var(--light-gray);
                padding: 10px 15px;
            }

            .table td:last-child {
                border-bottom: none;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: calc(50% - 30px);
                font-weight: 600;
                text-align: left;
                color: var(--dark);
            }

            .action-buttons {
                text-align: center;
                margin-top: 10px;
            }

            .action-buttons .btn {
                display: inline-block;
                margin: 2px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .modal-body {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .search-bar .col-md-4 {
                margin-bottom: 15px;
            }

            .stats-card {
                margin-bottom: 1rem;
            }
        }

        /* Print styles */
        @media print {

            .navbar,
            .back-btn,
            .search-section,
            .stats-section,
            .action-buttons,
            .btn-print,
            .modal,
            .dropdown,
            .modal-footer {
                display: none !important;
            }

            .card-custom {
                box-shadow: none;
                border: 1px solid #ddd;
                margin: 0;
            }

            body {
                background: white;
                padding: 0;
            }

            .table thead {
                background: #f8f9fa !important;
                color: black !important;
            }

            .table td,
            .table th {
                border: 1px solid #ddd !important;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card-custom">
            <div class="card-header-custom">
                <h2><i class="fas fa-users me-2"></i> Student Management</h2>
            </div>

            <div class="card-body p-4">
                <a href="teacher-dashboard.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>

                <!-- Stats Section -->
                <div class="row stats-section mb-4"> 
                    <div class="col-md-3 col-6">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($students); ?></div>
                            <div class="stats-label">Total Students</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($departments); ?></div>
                            <div class="stats-label">Total Departments</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stats-card">
                            <div class="stats-number">8</div>
                            <div class="stats-label">Semester</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stats-card">
                            <div class="stats-number">2</div>
                            <div class="stats-label">Shift</div>
                        </div>
                    </div>
                </div>

                <!-- Live Search Section -->
                <div class="search-section">
                    <h5 class="mb-3"><i class="fas fa-search me-2"></i> Live Search</h5>
                    <div class="row g-3 search-bar">
                        <div class="col-md-4">
                            <input type="text" id="liveSearchRoll" class="form-control" placeholder="🔍 Search by Roll Number...">
                        </div>
                        <div class="col-md-4">
                            <input type="text" id="liveSearchName" class="form-control" placeholder="👤 Search by Name...">
                        </div>
                        <div class="col-md-4">
                            <select id="liveSearchDept" class="form-select">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo $dept; ?>">
                                        <?php echo htmlspecialchars($dept); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Student Table -->
                <?php if ($students && count($students) > 0): ?>
                    <div class="table-responsive">
                        <table class="table align-middle table-hover" id="studentsTable">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Roll</th>
                                    <th>Department</th>
                                    <th>Semester</th>
                                    <th>Session</th>
                                    <th>Shift</th>
                                    <th>Phone</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $s): ?>
                                    <tr data-student='<?php echo json_encode($s); ?>'>
                                        <td data-label="Image">
                                            <img src="<?php echo !empty($s['image'])
                                                            ? 'uploads/students/' . $s['image']
                                                            : 'https://placehold.co/45x45/4361ee/ffffff?text=S'; ?>"
                                                class="student-img" alt="Student Image">
                                        </td>
                                        <td data-label="Name">
                                            <strong><?php echo htmlspecialchars($s['name']); ?></strong>
                                        </td>
                                        <td data-label="Roll">
                                            <span class="badge badge-custom badge-primary"><?php echo htmlspecialchars($s['roll']); ?></span>
                                        </td>
                                        <td data-label="Department">
                                            <span class="badge badge-custom badge-secondary"><?php echo htmlspecialchars($s['department']); ?></span>
                                        </td>
                                        <td data-label="Semester"><?php echo htmlspecialchars($s['semester']); ?></td>
                                        <td data-label="Session"><?php echo htmlspecialchars($s['session']); ?></td>
                                        <td data-label="Shift"><?php echo htmlspecialchars($s['shift']); ?></td>
                                        <td data-label="Phone"><?php echo htmlspecialchars($s['phone']); ?></td>
                                        <td data-label="Actions" class="action-buttons">
                                            <button class="btn btn-sm btn-primary view-student"
                                                data-bs-toggle="modal"
                                                data-bs-target="#studentModal"
                                                title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning alert-custom text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                        <h5>No Students Found</h5>
                        <p class="mb-0">No students match your search criteria. Try adjusting your filters.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Student Details Modal -->
    <div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentModalLabel">
                        <i class="fas fa-user-graduate me-2"></i> Student Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <img id="modalStudentImage" src="" class="student-detail-img" alt="Student Image">
                        <h3 id="modalStudentName" class="mb-1 fw-bold"></h3>
                        <p class="text-muted mb-0" id="modalStudentRoll"></p>
                        <span class="badge bg-primary mt-2" id="modalStudentStatus">Active Student</span>
                    </div>

                    <div class="student-info-card">
                        <h6 class="mb-3"><i class="fas fa-info-circle me-2"></i> Basic Information</h6>
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Roll Number</div>
                                    <div class="info-value" id="modalStudentRollNumber"></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Department</div>
                                    <div class="info-value" id="modalStudentDepartment"></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Semester</div>
                                    <div class="info-value" id="modalStudentSemester"></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Session</div>
                                    <div class="info-value" id="modalStudentSession"></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-sun"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Shift</div>
                                    <div class="info-value" id="modalStudentShift"></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Phone</div>
                                    <div class="info-value" id="modalStudentPhone"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Live Search Functionality
        function performLiveSearch() {
            const rollSearch = document.getElementById('liveSearchRoll').value.toLowerCase();
            const nameSearch = document.getElementById('liveSearchName').value.toLowerCase();
            const deptSearch = document.getElementById('liveSearchDept').value.toLowerCase();

            const rows = document.querySelectorAll('#studentsTable tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const roll = row.cells[2].textContent.toLowerCase();
                const name = row.cells[1].textContent.toLowerCase();
                const dept = row.cells[3].textContent.toLowerCase();

                const rollMatch = roll.includes(rollSearch);
                const nameMatch = name.includes(nameSearch);
                const deptMatch = deptSearch === '' || dept === deptSearch;

                if (rollMatch && nameMatch && deptMatch) {
                    row.style.display = '';
                    visibleCount++;

                    // Highlight matching text
                    highlightText(row.cells[1], nameSearch);
                    highlightText(row.cells[2], rollSearch);
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('visibleCount').textContent = visibleCount;
        }

        function highlightText(cell, searchText) {
            if (!searchText) return;

            const text = cell.textContent;
            const regex = new RegExp(`(${searchText})`, 'gi');
            cell.innerHTML = text.replace(regex, '<span class="highlight">$1</span>');
        }

        // Initialize live search
        document.addEventListener('DOMContentLoaded', function() {
            const searchInputs = [
                document.getElementById('liveSearchRoll'),
                document.getElementById('liveSearchName'),
                document.getElementById('liveSearchDept')
            ];

            searchInputs.forEach(input => {
                if (input) {
                    input.addEventListener('input', performLiveSearch);
                }
            });

            // Student modal functionality
            const viewButtons = document.querySelectorAll('.view-student');
            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const row = this.closest('tr');
                    const studentData = JSON.parse(row.getAttribute('data-student'));

                    // Populate modal with student data
                    document.getElementById('modalStudentImage').src =
                        studentData.image ? 'uploads/students/' + studentData.image :
                        'https://placehold.co/140x140/4361ee/ffffff?text=Student';
                    document.getElementById('modalStudentName').textContent = studentData.name;
                    document.getElementById('modalStudentRoll').textContent = 'Roll: ' + studentData.roll;
                    document.getElementById('modalStudentRollNumber').textContent = studentData.roll;
                    document.getElementById('modalStudentDepartment').textContent = studentData.department;
                    document.getElementById('modalStudentSemester').textContent = studentData.semester;
                    document.getElementById('modalStudentSession').textContent = studentData.session;
                    document.getElementById('modalStudentShift').textContent = studentData.shift;
                    document.getElementById('modalStudentPhone').textContent = studentData.phone;

                    // Set modal title
                    document.getElementById('studentModalLabel').textContent =
                        'Student Details - ' + studentData.name;
                });
            });
        });

        // Download student PDF
        function downloadStudentPDF(studentId) {
            // In a real implementation, this would make a request to a server-side script
            // For demo purposes, we'll simulate a download
            const link = document.createElement('a');
            link.href = `generate-student-pdf.php?id=${studentId}`;
            link.download = `student-${studentId}.pdf`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Show success message
            showNotification(`PDF for student ${studentId} is downloading...`, 'success');
        }

        // Print student list
        function printStudentList() {
            // Create a print-friendly version of the table
            const printWindow = window.open('', '_blank');
            const table = document.getElementById('studentsTable').cloneNode(true);

            // Remove action buttons from the print version
            const actionCells = table.querySelectorAll('td:last-child, th:last-child');
            actionCells.forEach(cell => cell.remove());

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Student List - ${new Date().toLocaleDateString()}</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .table { width: 100%; border-collapse: collapse; }
                        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        .table th { background-color: #f8f9fa; }
                        .text-center { text-align: center; }
                        .mb-3 { margin-bottom: 1rem; }
                    </style>
                </head>
                <body>
                    <h1 class="text-center mb-3">Student List</h1>
                    <p class="text-center mb-3">Generated on: ${new Date().toLocaleDateString()}</p>
                    ${table.outerHTML}
                    <script>
                        window.onload = function() { 
                            window.print(); 
                            setTimeout(function() { window.close(); }, 500);
                        }
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }

        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }
    </script>
</body>

</html>