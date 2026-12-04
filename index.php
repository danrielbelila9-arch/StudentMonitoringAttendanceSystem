
<?php

require 'config.php';
require 'includes/functions.php';

// Check if the user is already logged in
if (logged_in()) {

    $u = current_user($pdo);

    // Redirect based on user role
    if ($u && $u['role'] === 'admin') {

        redirect('admin/dashboard.php');

    } else {

        redirect('student/dashboard.php');

    }
}

// Redirect users who are not logged in
redirect('login.php');

?>
