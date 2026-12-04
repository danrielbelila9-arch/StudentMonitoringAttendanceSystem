
<?php

require 'config.php';
require 'includes/functions.php';

$error = '';

// Process student registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $sid = trim($_POST['student_id'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Validate registration details
    if (
        $name === '' ||
        $sid === '' ||
        strlen($pass) < 8 ||
        $pass !== $confirm
    ) {

        $error = 'Please complete all fields, make sure the passwords match, and use at least 8 characters.';

    } else {

        // Generate unique QR token
        $token = bin2hex(random_bytes(32));

        // Insert student account
        $q = $pdo->prepare("
            INSERT INTO users (
                full_name,
                student_id,
                password_hash,
                role,
                qr_token
            )
            VALUES (?, ?, ?, 'student', ?)
        ");

        try {

            $q->execute([
                $name,
                $sid,
                password_hash($pass, PASSWORD_DEFAULT),
                $token
            ]);

            flash('Registration successful. You can now log in using your Student ID.');

            redirect('login.php');

        } catch (PDOException $e) {

            $error = 'The Student ID is already registered. Please use a different ID.';

        }
    }
}

// Page settings
$page_title = 'Student Registration';
$asset_prefix = '';

require 'includes/header.php';
?>

<div class="card form-small">

    <h1>Student Registration</h1>

    <!-- Error Message -->
    <?php if ($error): ?>

        <div class="alert error">
            <?= h($error) ?>
        </div>

    <?php endif; ?>

    <!-- Registration Form -->
    <form method="POST">

        <?= csrf_field() ?>

        <label for="name">
            Full Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your full name"
            autocomplete="name"
            required
        >

        <label for="student_id">
            Student ID
        </label>

        <input
            type="text"
            id="student_id"
            name="student_id"
            placeholder="Enter your Student ID"
            required
        >

        <label for="password">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Create a password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <label for="confirm">
            Confirm Password
        </label>

        <input
            type="password"
            id="confirm"
            name="confirm"
            placeholder="Confirm your password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <!-- Form Buttons -->
        <div class="actions">

            <button type="submit">
                Create Account
            </button>

            <a href="login.php" class="btn secondary">
                Back to Login
            </a>

        </div>

    </form>

    <p class="muted">
        Each Student ID must be unique. Use the correct Student ID issued by your school.
    </p>

</div>

<?php require 'includes/footer.php'; ?>
