
<?php

require 'config.php';

// Clear all session variables
$_SESSION = [];

// Destroy the current session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;

?>
