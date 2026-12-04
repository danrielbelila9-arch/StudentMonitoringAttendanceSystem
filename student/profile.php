
<?php

require '../config.php';
require '../includes/functions.php';

$student = require_login($pdo);

if ($student['role'] !== 'student') {
    redirect('../admin/dashboard.php');
}

$error = '';

// Get current student information
$q = $pdo->prepare("
    SELECT full_name, student_id, email, role, profile_picture
    FROM users
    WHERE id = ?
");

$q->execute([$student['id']]);
$profile = $q->fetch();

if (!$profile) {
    redirect('dashboard.php');
}

// Process profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $oldPicture = $profile['profile_picture'];
    $newPicture = $oldPicture;
    $uploadedPath = null;

    if ($name === '') {
        $error = 'Full name is required.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    }

    // Check duplicate email
    if ($error === '' && $email !== '') {

        $check = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = ? AND id != ?
            LIMIT 1
        ");

        $check->execute([$email, $student['id']]);

        if ($check->fetch()) {
            $error = 'This email address is already in use.';
        }
    }

    // Process profile picture
    if ($error === '' && isset($_FILES['profile_picture']) &&
        $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['profile_picture'];

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $error = 'The profile picture could not be uploaded.';

        } elseif ($file['size'] > 2 * 1024 * 1024) {

            $error = 'Profile picture must not exceed 2 MB.';

        } else {

            $imageInfo = @getimagesize($file['tmp_name']);

            $mime = $imageInfo['mime'] ?? '';

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!$imageInfo || !isset($allowedTypes[$mime])) {

                $error = 'Only JPG, PNG, and WEBP images are allowed.';

            } else {

                $uploadDir = '../uploads/profiles/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $fileName = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$mime];

                $destination = $uploadDir . $fileName;

                if (move_uploaded_file($file['tmp_name'], $destination)) {

                    $newPicture = $fileName;
                    $uploadedPath = $destination;

                } else {

                    $error = 'Unable to save the uploaded profile picture.';

                }
            }
        }
    }

    // Save student profile
    if ($error === '') {

        try {

            $update = $pdo->prepare("
                UPDATE users
                SET full_name = ?, email = ?, profile_picture = ?
                WHERE id = ?
            ");

            $update->execute([
                $name,
                $email !== '' ? $email : null,
                $newPicture,
                $student['id']
            ]);

            // Delete previous picture after successful update
            if (
                $uploadedPath !== null &&
                $oldPicture &&
                basename($oldPicture) === $oldPicture
            ) {
                $oldPath = '../uploads/profiles/' . $oldPicture;

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            flash('Profile updated successfully.');
            redirect('profile.php');

        } catch (PDOException $e) {

            if ($uploadedPath && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            $error = 'Unable to update your profile. Please try again.';
        }
    }

    // Keep form values when an error occurs
    $profile['full_name'] = $name;
    $profile['email'] = $email;
    $profile['profile_picture'] = $newPicture;
}

// Page settings
$page_title = 'Student Profile';
$asset_prefix = '../';
$nav_user = $student;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';
?>

<div class="card form-small">

    <h1>My Profile</h1>

    <div class="actions" style="margin-bottom:20px;">

        <a href="dashboard.php" class="btn secondary">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>

    </div>

    <div class="center" style="margin-bottom:20px;">

        <?php if (!empty($profile['profile_picture'])): ?>

            <img
                src="../uploads/profiles/<?= h($profile['profile_picture']) ?>"
                alt="Student Profile Picture"
                style="width:130px;height:130px;border-radius:50%;object-fit:cover;"
            >

        <?php else: ?>

            <div style="width:130px;height:130px;border-radius:50%;background:#e5ece7;display:flex;align-items:center;justify-content:center;margin:auto;">
                <i class="fas fa-user" style="font-size:55px;color:#176b50;"></i>
            </div>

        <?php endif; ?>

    </div>

    <form method="POST" enctype="multipart/form-data">

        <?= csrf_field() ?>

        <label for="full_name">Full Name</label>

        <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?= h($profile['full_name']) ?>"
            required
        >

        <label for="student_id">Student ID</label>

        <input
            type="text"
            id="student_id"
            value="<?= h($profile['student_id']) ?>"
            disabled
        >

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= h($profile['email'] ?? '') ?>"
            placeholder="Enter your email address"
        >

        <label for="profile_picture">Profile Picture</label>

        <input
            type="file"
            id="profile_picture"
            name="profile_picture"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        >

        <small class="muted">
            Accepted formats: JPG, PNG, WEBP. Maximum size: 2 MB.
        </small>

        <label>Account Role</label>

        <input type="text" value="Student" disabled>

        <div class="actions" style="margin-top:20px;">

            <button type="submit">
                <i class="fas fa-save"></i>
                Save Changes
            </button>

            <a href="dashboard.php" class="btn secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

<?php require '../includes/footer.php'; ?>
