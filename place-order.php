<?php
require_once "php/core.php";
session_start();

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Login required.'); window.location.href='auth.html';</script>";
    exit;
}

$user_id = $_SESSION['user']['id'];
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<script>alert('Cart is empty.'); window.location.href='cart.html';</script>";
    exit;
}

$productObj = new Product();
$total = 0;

foreach ($cart as $pid => $qty) {
    $result = $productObj->conn->query("SELECT price FROM products WHERE id = $pid");
    if ($result && $row = $result->fetch_assoc()) {
        $total += $row['price'] * $qty;
    }
}

$db = new Database();
$db->conn->query("INSERT INTO orders (user_id, total) VALUES ($user_id, $total)");
unset($_SESSION['cart']);

echo "<script>alert('Order placed successfully!'); window.location.href='index.html';</script>";
?>
