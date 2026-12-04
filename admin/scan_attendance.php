
<?php

require '../config.php';
require '../includes/functions.php';

$admin = require_admin($pdo);

// Set JSON response header
header('Content-Type: application/json; charset=utf-8');

// Read scanned QR code
$data = json_decode(file_get_contents('php://input'), true);
$token = $data['qr'] ?? '';

// Validate QR token
if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {

    http_response_code(400);

    echo json_encode([
        'ok' => false,
        'message' => 'Invalid QR code.'
    ]);

    exit;
}

// Find student using QR token
$q = $pdo->prepare("
    SELECT id, full_name, student_id
    FROM users
    WHERE qr_token = ? AND role = 'student'
");

$q->execute([$token]);

$student = $q->fetch();

// Check if student exists
if (!$student) {

    http_response_code(404);

    echo json_encode([
        'ok' => false,
        'message' => 'Student QR code not recognized.'
    ]);

    exit;
}

// Get current date and time
$today = date('Y-m-d');
$now = date('Y-m-d H:i:s');

// Get attendance settings
$lateTime = setting($pdo, 'late_time', '08:00');

// Determine attendance status
$status = date('H:i') > $lateTime ? 'Late' : 'Present';

// Check existing attendance
$q = $pdo->prepare("
    SELECT status, time_in
    FROM attendance
    WHERE student_user_id = ?
    AND attendance_date = ?
");

$q->execute([
    $student['id'],
    $today
]);

$existing = $q->fetch();

// Prevent duplicate attendance
if ($existing) {

    echo json_encode([
        'ok' => true,
        'message' => $student['full_name']
            . ' (' . $student['student_id'] . ')'
            . ' — Already recorded as '
            . $existing['status']
            . ' at '
            . $existing['time_in'] . '.'
    ]);

    exit;
}

// Save attendance record
$q = $pdo->prepare("
    INSERT INTO attendance (
        student_user_id,
        attendance_date,
        time_in,
        status,
        scanned_by
    )
    VALUES (?, ?, ?, ?, ?)
");

$q->execute([
    $student['id'],
    $today,
    $now,
    $status,
    $admin['id']
]);

// Return successful response
echo json_encode([
    'ok' => true,
    'message' => $student['full_name']
        . ' (' . $student['student_id'] . ')'
        . ' — ' . $status
        . ' at ' . date('h:i:s A') . '.'
]);

exit;
