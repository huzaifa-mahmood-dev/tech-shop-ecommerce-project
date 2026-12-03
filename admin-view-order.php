<?php
require_once "php/core.php";

$orders = (new Database())->conn->query("SELECT o.id, u.name, o.total, o.status, o.created_at
                                         FROM orders o
                                         JOIN users u ON o.user_id = u.id");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Orders</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header><h1>All Orders</h1></header>
  <main class="cart">
    <table>
      <tr>
        <th>ID</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
      <?php while ($order = $orders->fetch_assoc()) : ?>
      <tr>
        <td><?= $order['id'] ?></td>
        <td><?= $order['name'] ?></td>
        <td>$<?= $order['total'] ?></td>
        <td><?= $order['status'] ?></td>
        <td><?= $order['created_at'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </main>
</body>
</html>
