<?php
require_once 'Product.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = new Product();
    
    // Validate required fields
    $required_fields = ['name', 'description', 'price', 'stock', 'category'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            $missing_fields[] = $field;
        }
    }
    
    if (!empty($missing_fields)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category = htmlspecialchars(trim($_POST['category']));
    $image = isset($_POST['image']) ? htmlspecialchars(trim($_POST['image'])) : null;
    
    // Validate price and stock
    if ($price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Price must be greater than 0']);
        exit;
    }
    
    if ($stock < 0) {
        echo json_encode(['success' => false, 'message' => 'Stock cannot be negative']);
        exit;
    }
    
    try {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Update existing product
            $id = intval($_POST['id']);
            $result = $product->updateProduct($id, $name, $description, $price, $stock, $category, $image);
            $message = $result ? 'Product updated successfully' : 'Failed to update product';
        } else {
            // Add new product
            $result = $product->addProduct($name, $description, $price, $stock, $category, $image);
            $message = $result ? 'Product added successfully' : 'Failed to add product';
        }
        
        echo json_encode(['success' => $result, 'message' => $message]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    // Get product by ID
    $product = new Product();
    $id = intval($_GET['id']);
    $productData = $product->getProductById($id);
    
    if ($productData) {
        echo json_encode(['success' => true, 'data' => $productData]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
