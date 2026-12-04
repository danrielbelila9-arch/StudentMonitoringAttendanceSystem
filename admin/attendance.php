
<?php

require '../config.php';
require '../includes/functions.php';

// Check admin access
$admin = require_admin($pdo);

// Get filter values
$date = $_GET['date'] ?? date('Y-m-d');
$status = $_GET['status'] ?? '';

// Validate date
$dateObject = DateTime::createFromFormat('Y-m-d', $date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
    $date = date('Y-m-d');
}

// Build attendance query
$sql = "
    SELECT
        a.*,
        u.full_name,
        u.student_id
    FROM attendance a
    JOIN users u ON u.id = a.student_user_id
    WHERE a.attendance_date = ?
";

$args = [$date];

// Apply status filter
if (in_array($status, ['Present', 'Late', 'Absent'], true)) {
    $sql .= " AND a.status = ?";
    $args[] = $status;
}

// Sort records alphabetically
$sql .= " ORDER BY u.full_name";

// Execute query
$q = $pdo->prepare($sql);
$q->execute($args);

$rows = $q->fetchAll();

// Page settings
$page_title = 'Attendance Records';
$asset_prefix = '../';
$nav_user = $admin;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';
?>

<!-- Back Button -->
<div class="actions" style="margin-bottom: 20px;">

    <a href="dashboard.php" class="btn secondary">
        <i class="fas fa-arrow-left"></i>
        Back to Dashboard
    </a>

</div>

<!-- Page Heading -->
<h1>Attendance Records</h1>

<!-- Attendance Filters -->
<div class="card">

    <form method="get" class="grid">

        <div>
            <label>Date</label>

            <input
                type="date"
                name="date"
                value="<?= h($date) ?>"
            >
        </div>

        <div>
            <label>Status</label>

            <select name="status">

                <option value="">All</option>

                <?php foreach (['Present', 'Late', 'Absent'] as $s): ?>

                    <option
                        value="<?= h($s) ?>"
                        <?= ($status === $s) ? 'selected' : '' ?>
                    >
                        <?= h($s) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="actions">

            <button type="submit">
                Filter
            </button>

            <a
                class="btn secondary"
                href="export.php?date=<?= h($date) ?>"
            >
                Export CSV
            </a>

        </div>

    </form>

</div>

<!-- Attendance Table -->
<div class="card">

    <h2>Attendance List</h2>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($rows as $r): ?>

                    <tr>

                        <td>
                            <?= h($r['full_name']) ?>
                        </td>

                        <td>
                            <?= h($r['student_id']) ?>
                        </td>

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
                        <td colspan="5" class="muted">
                            No attendance records found for the selected filters.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <p class="muted">
        Total Records: <?= count($rows) ?>
    </p>

</div>

<?php require '../includes/footer.php'; ?>
