
<?php

require '../config.php';
require '../includes/functions.php';

// Check student login
$student = require_login($pdo);

$error = '';

// Process password update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $old = $_POST['old'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Get current password hash
    $q = $pdo->prepare("
        SELECT password_hash
        FROM users
        WHERE id = ?
    ");

    $q->execute([$student['id']]);

    $hash = $q->fetchColumn();

    // Validate current password
    if (!$hash || !password_verify($old, $hash)) {

        $error = 'The current password is incorrect.';

    } elseif (strlen($new) < 8 || $new !== $confirm) {

        $error = 'The new password must contain at least 8 characters, and both passwords must match.';

    } else {

        // Update password
        $q = $pdo->prepare("
            UPDATE users
            SET password_hash = ?
            WHERE id = ?
        ");

        $q->execute([
            password_hash($new, PASSWORD_DEFAULT),
            $student['id']
        ]);

        flash('Password changed successfully.');

        redirect('dashboard.php');
    }
}

// Page settings
$page_title = 'Change Password';
$asset_prefix = '../';
$nav_user = $student;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';
?>

<div class="card form-small">

    <h1>Change Password</h1>

    <!-- Error Message -->
    <?php if ($error): ?>

        <div class="alert error">
            <?= h($error) ?>
        </div>

    <?php endif; ?>

    <!-- Change Password Form -->
    <form method="POST">

        <?= csrf_field() ?>

        <label for="old">
            Current Password
        </label>

        <input
            type="password"
            id="old"
            name="old"
            placeholder="Enter your current password"
            autocomplete="current-password"
            required
        >

        <label for="new">
            New Password
        </label>

        <input
            type="password"
            id="new"
            name="new"
            placeholder="Enter your new password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <label for="confirm">
            Confirm New Password
        </label>

        <input
            type="password"
            id="confirm"
            name="confirm"
            placeholder="Confirm your new password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <!-- Form Buttons -->
        <div class="actions">

            <button type="submit">
                <i class="fas fa-save"></i>
                Update Password
            </button>

            <a href="dashboard.php" class="btn secondary">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>

        </div>

    </form>

</div>

<?php require '../includes/footer.php'; ?>
