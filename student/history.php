
<?php

require '../config.php';
require '../includes/functions.php';

// Check student login
$student = require_login($pdo);

// Make sure the account is a student
if ($student['role'] !== 'student') {
    redirect('../admin/dashboard.php');
}

// Get all attendance records of the logged-in student
$q = $pdo->prepare("
    SELECT attendance_date, time_in, status
    FROM attendance
    WHERE student_user_id = ?
    ORDER BY attendance_date DESC
");

$q->execute([$student['id']]);

$rows = $q->fetchAll();

// Page settings
$page_title = 'My Attendance History';
$asset_prefix = '../';
$nav_user = $student;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';
?>

<div class="card">

    <!-- Page Header -->
    <h1>My Attendance History</h1>

    <!-- Back Button -->
    <div class="actions" style="margin-bottom: 20px;">

        <a href="dashboard.php" class="btn secondary">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>

    </div>

    <!-- Attendance Table -->
    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($rows as $r): ?>

                    <tr>

                        <td>
                            <?= h($r['attendance_date']) ?>
                        </td>

                        <td>
                            <?= h($r['time_in'] ?? '—') ?>
                        </td>

                        <td>
                            <span class="badge <?= h($r['status']) ?>">
                                <?= h($r['status']) ?>
                            </span>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($rows)): ?>

                    <tr>
                        <td colspan="3" class="muted">
                            No attendance records found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require '../includes/footer.php'; ?>
