
<?php

require 'config.php';
require 'includes/functions.php';

$error = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    // Find user by email or student ID
    $q = $pdo->prepare("
        SELECT *
        FROM users
        WHERE email = ? OR student_id = ?
        LIMIT 1
    ");

    $q->execute([$login, $login]);

    $u = $q->fetch();

    // Verify login credentials
    if ($u && password_verify($pass, $u['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $u['id'];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        // Redirect based on user role
        if ($u['role'] === 'admin') {

            redirect('admin/dashboard.php');

        } else {

            redirect('student/dashboard.php');

        }

    } else {

        $error = 'Invalid login credentials. Please try again.';

    }
}

// Page settings
$page_title = 'Login';
$asset_prefix = '';

require 'includes/header.php';
?>

<div class="card form-small">

    <h1>Login</h1>

    <p class="muted">
        Use your email address (Admin/Teacher) or Student ID (Student).
    </p>

    <!-- Error Message -->
    <?php if ($error): ?>

        <div class="alert error">
            <?= h($error) ?>
        </div>

    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST">

        <?= csrf_field() ?>

        <label for="login">
            Email / Student ID
        </label>

        <input
            type="text"
            id="login"
            name="login"
            placeholder="Enter your email or Student ID"
            autocomplete="username"
            required
            autofocus
        >

        <label for="password">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >

        <!-- Form Buttons -->
        <div class="actions">

            <button type="submit">
                Login
            </button>

            <a href="register.php" class="btn secondary">
                Student Registration
            </a>

        </div>

    </form>

    <p class="muted">
        First time?
        <a href="setup_admin.php">Create Admin Account</a>.
    </p>

</div>

<?php require 'includes/footer.php'; ?>
