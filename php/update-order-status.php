<?php
require_once "php/core.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $db = new Database();
    $stmt = $db->conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);

    if ($stmt->execute()) {
        echo "<script>alert('Order status updated.'); window.location.href='admin-orders.html';</script>";
    } else {
        echo "<script>alert('Failed to update order.'); window.location.href='admin-orders.html';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin-orders.html';</script>";
}
?>
