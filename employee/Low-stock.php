<?php
session_start();
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['employee_id'])) {
    header("Location: shop-login.php");
    exit();
}


$currentDateTime = date('Y-m-d H:i:s');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="employee_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Employee Dashboard</title>
</head>
<body>

    <div class="container">
        <header class="top">
            <div><img class="logo" src="../fruitcart-logo.png" alt="Fruit Cart Logo"></div>
            <div class="own-dash"><h1>Welcome, <?php echo $_SESSION['username']; ?></h1></div>
            <p>Date & Time : <?php echo $currentDateTime; ?></p>
            <div>
                <button class="logout" onclick="window.location.href='employee_dashboard.php'">Back</button>
            </div>
        </header>
    </div>

    <div class="content">
    <div class="Low-stock">
            <h2>Low Stock Items</h2>
            <?php
            // Query to fetch products below the low stock threshold
            $lowStockItemsQuery = "SELECT product_id, product_name, quantity_in_stock 
                                FROM products 
                                WHERE quantity_in_stock <= low_stock_threshold 
                                AND status = 1";
            $lowStockItemsResult = $conn->query($lowStockItemsQuery);

            // Check if there are low stock items
            if ($lowStockItemsResult && $lowStockItemsResult->num_rows > 0) {
                echo "<table class='low-stock-table'>";
                echo "<thead>";
                echo "<tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Quantity Left</th>
                    </tr>";
                echo "</thead>";
                echo "<tbody>";
                while ($row = $lowStockItemsResult->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['product_id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                    echo "<td>" . $row['quantity_in_stock'] . "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p class='no-low-stock'>All products are sufficiently stocked.</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>