
<?php

require '../config.php';
require '../includes/functions.php';

// Check admin access
$admin = require_admin($pdo);

// Verify CSRF token
verify_csrf();

// Start database transaction
$pdo->beginTransaction();

try {

    // Mark students without attendance records as Absent
    $q = $pdo->prepare("
        INSERT IGNORE INTO attendance (
            student_user_id,
            attendance_date,
            time_in,
            status,
            scanned_by
        )
        SELECT
            id,
            CURDATE(),
            NULL,
            'Absent',
            ?
        FROM users
        WHERE role = 'student'
    ");

    $q->execute([$admin['id']]);

    // Get number of students marked Absent
    $count = $q->rowCount();

    // Save database changes
    $pdo->commit();

    flash("$count student(s) marked Absent for today.");

} catch (Throwable $e) {

    // Undo database changes if an error occurs
    $pdo->rollBack();

    flash(
        'Unable to close attendance. Please try again.',
        'error'
    );
}

// Return to Admin Dashboard
redirect('dashboard.php');
