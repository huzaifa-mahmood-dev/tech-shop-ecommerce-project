<?php
require_once "php/core.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role']; // 'user' or 'admin'

    if ($role === 'admin') {
        $admin = new Admin();
        $result = $admin->login($email, $password);
    } else {
        $user = new User();
        $result = $user->login($email, $password);
    }

    if ($result) {
        session_start();
        $_SESSION['user'] = $result;
        $_SESSION['role'] = $role;
        if ($role === 'admin') {
            header("Location: admin-dashboard.html");
        } else {
            header("Location: index.html");
        }
        exit();
    } else {
        echo "<script>alert('Invalid credentials'); window.location.href='auth.html';</script>";
    }
}
?>
