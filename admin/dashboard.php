
<?php

require '../config.php';
require '../includes/functions.php';

// Check admin access
$admin = require_admin($pdo);

// Count registered students
$students = (int) $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE role = 'student'
")->fetchColumn();

// Count students marked Present or Late today
$today = (int) $pdo->query("
    SELECT COUNT(*)
    FROM attendance
    WHERE attendance_date = CURDATE()
    AND status IN ('Present', 'Late')
")->fetchColumn();

// Count students marked Late today
$late = (int) $pdo->query("
    SELECT COUNT(*)
    FROM attendance
    WHERE attendance_date = CURDATE()
    AND status = 'Late'
")->fetchColumn();

// Page settings
$page_title = 'Admin Dashboard';
$asset_prefix = '../';
$nav_user = $admin;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';
?>

<!-- Dashboard Heading -->
<h1>Admin Dashboard</h1>

<!-- Dashboard Statistics -->
<div class="grid">

    <div class="card">
        <div class="muted">Registered Students</div>
        <div class="stat">
            <?= $students ?>
        </div>
    </div>

    <div class="card">
        <div class="muted">Present / Late Today</div>
        <div class="stat">
            <?= $today ?>
        </div>
    </div>

    <div class="card">
        <div class="muted">Late Today</div>
        <div class="stat">
            <?= $late ?>
        </div>
    </div>

</div>

<!-- Attendance Management -->
<div class="card">

    <h2>Attendance Management</h2>

    <div class="actions">

        <a class="btn" href="students.php">
            Manage Students
        </a>

        <a class="btn" href="scanner.php">
            Open QR Scanner
        </a>

        <a class="btn" href="attendance.php">
            Attendance Records
        </a>

        <a class="btn secondary" href="settings.php">
            Settings
        </a>

    </div>

</div>

<!-- End of Day Attendance -->
<div class="card">

    <h2>End of Day</h2>

    <p>
        Mark all students without an attendance record
        as Absent for today.
    </p>

    <form
        method="post"
        action="close_day.php"
        onsubmit="return confirm('Mark all unscanned students as Absent for today?')"
    >

        <?= csrf_field() ?>

        <button type="submit" class="danger">
            Close Attendance / Mark Absent
        </button>

    </form>

</div>

<?php require '../includes/footer.php'; ?>
