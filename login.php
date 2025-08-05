<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Hardcoded credentials
$valid_username = 'admin';
$valid_password = 'Pass@123$';

if ($username === $valid_username && $password === $valid_password) {
    $_SESSION['logged_in'] = true;
    $_SESSION['user'] = $username;
    header('Location: home.php');
    exit;
} else {
    header('Location: home.php?error=1');
    exit;
}
?>
