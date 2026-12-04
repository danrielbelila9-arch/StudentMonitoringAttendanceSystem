
<?php
require '../config.php';
require '../includes/functions.php';

$admin = require_admin($pdo);
$error = '';

// Save attendance settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $time = $_POST['late_time'] ?? '';

    if (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {

        $q = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value)
            VALUES ('late_time', ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");

        $q->execute([$time]);

        flash('Late time updated successfully.');
        redirect('settings.php');

    } else {
        $error = 'Invalid time. Please enter a valid time.';
    }
}

// Get current late time
$time = setting($pdo, 'late_time', '08:00');

// Page settings
$page_title = 'Settings';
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

<!-- Attendance Settings -->
<div class="card form-small">

    <h1>Attendance Settings</h1>

    <p>
        Students scanned after the specified time will automatically
        be marked as Late.
    </p>

    <!-- Error Message -->
    <?php if ($error): ?>
        <div class="alert error">
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <!-- Settings Form -->
    <form method="post">

        <?= csrf_field() ?>

        <label>Late After (24-Hour Format)</label>

        <input
            type="time"
            name="late_time"
            value="<?= h($time) ?>"
            required
        >

        <div class="actions">
            <button type="submit">
                Save Settings
            </button>
        </div>

    </form>

</div>

<?php require '../includes/footer.php'; ?>
