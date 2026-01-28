<?php

include('../connection.php');
session_start();

// Ensure the cart session array exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get product data from the AJAX request
$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

// Calculate the total price
$total_price = $price * $quantity;

// Check if the product is already in the cart
$is_existing = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['product_id'] == $product_id) {
        $item['quantity'] += $quantity; // Update quantity
        $item['total_price'] += $total_price; // Update total price
        $is_existing = true;
        break;
    }
}

if (!$is_existing) {
    // Add new product to the cart
    $_SESSION['cart'][] = [
        'product_id' => $product_id,
        'product_name' => $product_name,
        'price' => $price,
        'quantity' => $quantity,
        'total_price' => $total_price,
    ];
}

echo "Added $product_name to the cart successfully!";
?>
