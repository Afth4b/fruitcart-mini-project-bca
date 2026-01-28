<?php
require_once("../connection.php");

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login/shop-login.php"); // Redirect to login page if not logged in
    exit;
}

// Add role-specific restrictions if needed (optional)
if ($_SESSION['role'] != 'owner') {
    echo "Access denied. Only admins can access this page.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="owner_dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Owner Dashboard</title>
</head>
<body>

<div class="container">
    <!-- Top Header Section -->
    <header class="top">
        <div><img class="logo" src="../fruitcart-logo.png" alt="Fruit Cart Logo"></div>
        <div class="own-dash"><h1>Owner Dashboard</h1></div>
        <div>
            <button class="logout" onclick="window.location.href='../logout.php'">Logout</button>
        </div>
    </header>

    <!-- Main Content Section -->
    <nav class="content">
        <button class="own-button" onclick="window.location.href='emp_management.php'">Employee Management</button>
        <button class="own-button" onclick="window.location.href='product_management.php'">Product Management</button>
        <button class="own-button" onclick="window.location.href='sales_report.php'">Sales Report</button>
        <button class="own-button" onclick="window.location.href='customer_management.php'">Customer Management</button>
        <button class="own-button" onclick="window.location.href='dashboard.php'">Dashboard Overview</button>

    </nav>
</div>

</body>
</html>
