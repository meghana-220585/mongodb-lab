<?php
session_start();
require __DIR__ . '/config/db.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    die("Email and password required");
}

$user = $users->findOne(['email' => $email]);

if (!$user) {
    die("User not found <a href='index.html'>Go back</a>");
}

if (!password_verify($password, $user['password'])) {
    die("Wrong password <a href='index.html'>Go back</a>");
}

$_SESSION['user'] = $user['email'];

header("Location: dashboard.php");
exit;
?>