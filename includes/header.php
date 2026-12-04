
<?php

require_once __DIR__ . '/functions.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= h($page_title ?? 'Student Attendance System') ?></title>

    <link
        rel="stylesheet"
        href="<?= h($asset_prefix ?? '') ?>assets/style.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    >

</head>

<body>

    <header class="topbar">

        <a class="brand" href="<?= h($home_link ?? 'index.php') ?>">
            Student Attendance System
        </a>

        <nav>

            <?php if (!empty($nav_user)): ?>

                <span>
                    <?= h($nav_user['full_name']) ?>
                </span>

                <a href="profile.php">
                    <i class="fas fa-user-circle"></i>
                    My Profile
                </a>

                <a href="<?= h($logout_link ?? 'logout.php') ?>">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>

            <?php endif; ?>

        </nav>

    </header>

    <main class="container">

        <?php show_flash(); ?>
