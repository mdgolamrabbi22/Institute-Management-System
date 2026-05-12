<?php
include_once 'includes/db.php';

header('Content-Type: application/json');

try {
    // Get search and sort parameters
    $search = isset($_POST['search']) ? $_POST['search'] : '';
    $sort = isset($_POST['sort']) ? $_POST['sort'] : 'roll';
    
    // Build query
    $query = "SELECT * FROM students";
    
    // Add search condition if provided
    if (!empty($search)) {
        $query .= " WHERE name LIKE :search OR roll LIKE :search";
    }
    
    // Add sorting
    switch($sort) {
        case 'name':
            $query .= " ORDER BY name ASC";
            break;
        case 'department':
            $query .= " ORDER BY department ASC, roll ASC";
            break;
        case 'semester':
            // Custom sorting for semester (1st, 2nd, 3rd, etc.)
            $query .= " ORDER BY 
                CASE 
                    WHEN semester LIKE '1%' THEN 1
                    WHEN semester LIKE '2%' THEN 2
                    WHEN semester LIKE '3%' THEN 3
                    WHEN semester LIKE '4%' THEN 4
                    WHEN semester LIKE '5%' THEN 5
                    WHEN semester LIKE '6%' THEN 6
                    WHEN semester LIKE '7%' THEN 7
                    WHEN semester LIKE '8%' THEN 8
                    ELSE 9
                END, roll ASC";
            break;
        case 'shift':
            $query .= " ORDER BY shift ASC, roll ASC";
            break;
        default:
            $query .= " ORDER BY roll ASC";
    }
    
    // Prepare and execute query
    $stmt = $pdo->prepare($query);
    
    if (!empty($search)) {
        $searchTerm = "%$search%";
        $stmt->bindParam(':search', $searchTerm);
    }
    
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($students);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>