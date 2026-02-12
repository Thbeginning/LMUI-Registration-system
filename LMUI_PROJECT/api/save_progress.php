<?php
// api/save_progress.php
header('Content-Type: application/json');
require_once '../db.php';
session_start();

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['status' => 'error', 'message' => 'No data provided']);
    exit;
}

$phone = $input['phone'] ?? '';
$field = $input['field'] ?? '';
$value = $input['value'] ?? '';

if (empty($phone)) {
    echo json_encode(['status' => 'error', 'message' => 'Phone number required']);
    exit;
}

try {
    // 1. Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit;
    }
    $userId = $_SESSION['user_id'];

    // 2. Check if student profile exists
    $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
    $stmt->execute([$userId]);
    $student = $stmt->fetch();

    if (!$student) {
        // Create new student profile
        $stmt = $pdo->prepare("INSERT INTO students (user_id, phone, full_name, sex, dob, program_type) VALUES (?, ?, '', 'Male', '2000-01-01', 'Degree')");
        $stmt->execute([$userId, $phone]);
        $studentId = $pdo->lastInsertId();
        
        // Initialize application
        $stmt = $pdo->prepare("INSERT INTO applications (student_id, progress_percent, status) VALUES (?, 20, 'draft')");
        $stmt->execute([$studentId]);
    } else {
        $studentId = $student['id'];
    }

    // 3. Update the specific field
    // Allowed fields whitelist to prevent SQL injection via column name
    $allowedFields = [
        'full_name', 'sex', 'dob', 'place_of_birth', 'address', 'phone', 'email', 'whatsapp_phone',
        'region_origin', 'division_origin', 'religion', 'religion_other',
        'academic_level', 'academic_year', 'program_type', 'faculty', 'specialty_first', 'specialty_second', 'date_admission',
        'father_name', 'father_phone', 'father_nationality', 'father_address',
        'mother_name', 'mother_phone', 'mother_nationality', 'mother_address',
        'sponsor_name', 'sponsor_phone', 'special_circumstances', 'referral_source', 'referral_details'
    ];
    
    if (in_array($field, $allowedFields)) {
        $sql = "UPDATE students SET $field = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$value, $studentId]);
        
        // Update session
        $_SESSION['user_id'] = $userId;
        $_SESSION['student_id'] = $studentId;

        echo json_encode(['status' => 'success', 'message' => 'Saved']);
    } else {
        echo json_encode(['status' => 'ignored', 'message' => 'Field not allowed']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
