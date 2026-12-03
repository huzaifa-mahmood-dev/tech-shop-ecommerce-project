<?php
require_once "php/core.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role']; // 'user' or 'admin'

    if ($role === 'admin') {
        $admin = new Admin();
        $success = $admin->register($name, $email, $password);
    } else {
        $user = new User();
        $success = $user->register($name, $email, $password);
    }

    if ($success) {
        echo "<script>alert('Registered successfully. Please login.'); window.location.href='auth.html';</script>";
    } else {
        echo "<script>alert('Registration failed. Try a different email.'); window.location.href='auth.html';</script>";
    }
}
?>
