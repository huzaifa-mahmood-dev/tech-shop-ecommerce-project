<?php
require_once "php/core.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $product = new Product();

    if ($product->delete($id)) {
        echo "<script>alert('Product deleted successfully.'); window.location.href='admin-products.html';</script>";
    } else {
        echo "<script>alert('Failed to delete product.'); window.location.href='admin-products.html';</script>";
    }
} else {
    echo "<script>alert('No product ID provided.'); window.location.href='admin-products.html';</script>";
}
?>
