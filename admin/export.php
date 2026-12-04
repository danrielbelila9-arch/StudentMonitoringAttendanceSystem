
<?php

require '../config.php';
require '../includes/functions.php';

// Check admin access
require_admin($pdo);

// Get selected attendance date
$date = $_GET['date'] ?? date('Y-m-d');

// Validate date format
$dateObject = DateTime::createFromFormat('Y-m-d', $date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
    http_response_code(400);
    exit('Invalid attendance date.');
}

// Get attendance records
$q = $pdo->prepare("
    SELECT
        u.full_name,
        u.student_id,
        a.attendance_date,
        a.time_in,
        a.status
    FROM attendance a
    JOIN users u ON u.id = a.student_user_id
    WHERE a.attendance_date = ?
    ORDER BY u.full_name
");

$q->execute([$date]);

// Set CSV download headers
header('Content-Type: text/csv; charset=utf-8');

header(
    'Content-Disposition: attachment; filename="attendance-'
    . $date
    . '.csv"'
);

// Open CSV output
$out = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel compatibility
fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Add CSV column headings
fputcsv($out, [
    'Student Name',
    'Student ID',
    'Date',
    'Time In',
    'Status'
]);

// Export attendance records
while ($row = $q->fetch(PDO::FETCH_ASSOC)) {

    fputcsv($out, [
        $row['full_name'],
        $row['student_id'],
        $row['attendance_date'],
        $row['time_in'],
        $row['status']
    ]);

}

// Close CSV output
fclose($out);

exit;
