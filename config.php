<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('Asia/Manila');

$db_host = 'localhost';
$db_name = 'student_management';
$db_user = 'root';
$db_pass = ''; // Palitan kung may MySQL password ang iyong XAMPP.

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    exit('Database connection failed. I-import muna ang database/student_management.sql at tingnan ang config.php.');
}
