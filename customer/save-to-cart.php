<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['id'])) {
    http_response_code(403);
    echo "Unauthorized";
    exit;
}

$product_id = $_POST['productId'];
$quantity = $_POST['quantity'];

if ($quantity <= 0) {
    http_response_code(400);
    echo "Invalid quantity";
    exit;
}

$customer_id = $_SESSION['id'];

// Fetch the product details to get the price and name
$sql = "SELECT product_name, price_per_kg FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo "Product not found";
    exit;
}

$product = $result->fetch_assoc();
$product_name = $product['product_name'];
$price_per_kg = $product['price_per_kg'];

// Calculate total price
$total_price = $price_per_kg * $quantity;

// Insert or update cart item in the database
$sql = "INSERT INTO customer_cart (customer_id, product_id, product_name, quantity, total_price) 
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity), total_price = VALUES(total_price)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iisdi", $customer_id, $product_id, $product_name, $quantity, $total_price);

if ($stmt->execute()) {
    echo "Item added to cart successfully";
} else {
    http_response_code(500);
    echo "Failed to add item to cart: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
