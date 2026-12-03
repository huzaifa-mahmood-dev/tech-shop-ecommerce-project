<?php
require_once "php/core.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];
    $image = $_POST['image']; 

    $product = new Product();
    if ($product->add($name, $desc, $price, $image)) {
        echo "<script>alert('Product added successfully.'); window.location.href='admin-products.html';</script>";
    } else {
        echo "<script>alert('Failed to add product.'); window.location.href='admin-products.html';</script>";
    }
}
?>
