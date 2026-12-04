
<?php
require '../config.php';
require '../includes/functions.php';

$admin = require_admin($pdo);

// Update or delete student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = (int)($_POST['id'] ?? 0);

    if (isset($_POST['delete'])) {
        $q = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $q->execute([$id]);

        flash('Student deleted.');
    } else {
        $name = trim($_POST['name'] ?? '');
        $sid = trim($_POST['student_id'] ?? '');
        $pass = $_POST['password'] ?? '';

        if ($name && $sid) {
            try {
                if ($pass !== '') {
                    $q = $pdo->prepare("
                        UPDATE users
                        SET full_name = ?, student_id = ?, password_hash = ?
                        WHERE id = ? AND role = 'student'
                    ");

                    $q->execute([
                        $name,
                        $sid,
                        password_hash($pass, PASSWORD_DEFAULT),
                        $id
                    ]);
                } else {
                    $q = $pdo->prepare("
                        UPDATE users
                        SET full_name = ?, student_id = ?
                        WHERE id = ? AND role = 'student'
                    ");

                    $q->execute([$name, $sid, $id]);
                }

                flash('Student updated.');
            } catch (PDOException $e) {
                flash('Student ID already exists.', 'error');
            }
        }
    }

    redirect('students.php');
}

// Get student for editing
$edit = null;

if (isset($_GET['edit'])) {
    $q = $pdo->prepare("
        SELECT *
        FROM users
        WHERE id = ? AND role = 'student'
    ");

    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}

// Get all students
$rows = $pdo->query("
    SELECT id, full_name, student_id, created_at
    FROM users
    WHERE role = 'student'
    ORDER BY full_name
")->fetchAll();

// Page settings
$page_title = 'Manage Students';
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
<h1>Manage Students</h1>

<!-- Edit Student Form -->
<?php if ($edit): ?>
    <div class="card">
        <h2>Edit Student</h2>

        <form method="post">
            <?= csrf_field() ?>

            <input
                type="hidden"
                name="id"
                value="<?= $edit['id'] ?>"
            >

            <label>Full Name</label>
            <input
                type="text"
                name="name"
                value="<?= h($edit['full_name']) ?>"
                required
            >

            <label>Student ID</label>
            <input
                type="text"
                name="student_id"
                value="<?= h($edit['student_id']) ?>"
                required
            >

            <label>New Password (Optional)</label>
            <input
                type="password"
                name="password"
                minlength="8"
            >

            <div class="actions">
                <button type="submit">Save Changes</button>

                <a class="btn secondary" href="students.php">
                    Cancel
                </a>
            </div>
        </form>
    </div>
<?php endif; ?>

<!-- Student List -->
<div class="card">

    <h2>Student List (<?= count($rows) ?>)</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= h($r['full_name']) ?></td>

                        <td><?= h($r['student_id']) ?></td>

                        <td><?= h($r['created_at']) ?></td>

                        <td>
                            <a href="?edit=<?= $r['id'] ?>">
                                Edit
                            </a>

                            |

                            <form
                                class="inline"
                                method="post"
                                onsubmit="return confirm('Delete this student and their attendance?')"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $r['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="danger"
                                    name="delete"
                                    value="1"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="4">No students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require '../includes/footer.php'; ?>
