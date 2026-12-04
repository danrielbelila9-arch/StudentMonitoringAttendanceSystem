
<?php

require '../config.php';
require '../includes/functions.php';

// Check student login
$student = require_login($pdo);

// Make sure the account is a student
if ($student['role'] !== 'student') {
    redirect('../admin/dashboard.php');
}

// Get recent attendance records
$q = $pdo->prepare("
    SELECT *
    FROM attendance
    WHERE student_user_id = ?
    ORDER BY attendance_date DESC
    LIMIT 10
");

$q->execute([$student['id']]);

$rows = $q->fetchAll();

// Page settings
$page_title = 'Student Dashboard';
$asset_prefix = '../';
$nav_user = $student;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';
?>

<!-- Student Welcome Section -->
<h1>
    Welcome, <?= h($student['full_name']) ?>
</h1>

<!-- Personal QR Code -->
<div class="card center">

    <h2>Your Personal QR Code</h2>

    <p class="muted">
        Show this QR code to your teacher when recording attendance.
    </p>

    <div id="qrcode" class="qr"></div>

    <p>
        <strong>Student ID:</strong>
        <?= h($student['student_id']) ?>
    </p>

    <button type="button" onclick="window.print()">
        <i class="fas fa-print"></i>
        Print QR Code
    </button>

</div>

<!-- Recent Attendance -->
<div class="card">

    <h2>My Recent Attendance</h2>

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

    <!-- Student Navigation -->
    <div class="actions">

        <a class="btn" href="history.php">
            <i class="fas fa-history"></i>
            View Full History
        </a>

        <a class="btn secondary" href="password.php">
            <i class="fas fa-lock"></i>
            Change Password
        </a>

    </div>

</div>

<!-- QR Code Generator -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    const qrContainer = document.getElementById('qrcode');

    new QRCode(qrContainer, {
        text: <?= json_encode($student['qr_token']) ?>,
        width: 250,
        height: 250,
        correctLevel: QRCode.CorrectLevel.H
    });
</script>

<?php require '../includes/footer.php'; ?>
