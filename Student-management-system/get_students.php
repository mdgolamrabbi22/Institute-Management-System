<?php
include_once 'includes/db.php';
session_start();

if(!isset($_SESSION['teacher_id'])){
    header("HTTP/1.1 403 Forbidden");
    exit("Access denied");
}

// Fetch students from database
try {
    $stmt = $pdo->prepare("SELECT id, name, roll, session, department FROM students ORDER BY roll");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($students);
} catch (PDOException $e) {
    header("HTTP/1.1 500 Internal Server Error");
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>