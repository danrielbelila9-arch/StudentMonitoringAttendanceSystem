
<?php

// Escape HTML output
function h($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Redirect to another page
function redirect(string $url): never
{
    header("Location: $url");
    exit;
}

// Check if user is logged in
function logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

// Get current logged-in user
function current_user(PDO $pdo): ?array
{
    if (!logged_in()) {
        return null;
    }

    $q = $pdo->prepare("
        SELECT
            id,
            full_name,
            student_id,
            email,
            role,
            qr_token
        FROM users
        WHERE id = ?
    ");

    $q->execute([$_SESSION['user_id']]);

    return $q->fetch() ?: null;
}

// Require user login
function require_login(PDO $pdo): array
{
    $user = current_user($pdo);

    if (!$user) {
        redirect('../login.php');
    }

    return $user;
}

// Require admin access
function require_admin(PDO $pdo): array
{
    $user = require_login($pdo);

    if ($user['role'] !== 'admin') {
        redirect('../student/dashboard.php');
    }

    return $user;
}

// Generate CSRF hidden input field
function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf" value="'
        . h($_SESSION['csrf'])
        . '">';
}

// Verify CSRF token
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $sessionToken = $_SESSION['csrf'] ?? '';
        $formToken = $_POST['csrf'] ?? '';

        if (
            !is_string($sessionToken) ||
            !is_string($formToken) ||
            $sessionToken === '' ||
            !hash_equals($sessionToken, $formToken)
        ) {
            http_response_code(419);

            exit('Invalid form token. Please go back and try again.');
        }
    }
}

// Store flash message
function flash(
    string $message,
    string $type = 'success'
): void {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

// Display flash message
function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {

        $message = $_SESSION['flash'];

        echo '<div class="alert '
            . h($message['type'])
            . '">'
            . h($message['message'])
            . '</div>';

        unset($_SESSION['flash']);
    }
}

// Get system setting
function setting(
    PDO $pdo,
    string $key,
    string $default = ''
): string {

    $q = $pdo->prepare("
        SELECT setting_value
        FROM settings
        WHERE setting_key = ?
    ");

    $q->execute([$key]);

    $value = $q->fetchColumn();

    return ($value !== false && $value !== null)
        ? (string) $value
        : $default;
}
