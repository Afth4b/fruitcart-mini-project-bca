<?php
session_start();
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Initialize variables
$totalBilledToday = 0.00;
$totalSalesToday = 0;
$lowStockCount = 0;
$employeeCount = 0;

// Get today's date
$today = date('Y-m-d');

// Calculate the total amount billed today and number of sales
$billedQuery = "SELECT SUM(total_amount) AS total_billed, COUNT(*) AS total_sales 
                FROM sales 
                WHERE sale_date = ?";
$stmt = $conn->prepare($billedQuery);
$stmt->bind_param("s", $today);
$stmt->execute();
$billedResult = $stmt->get_result();
if ($billedResult && $row = $billedResult->fetch_assoc()) {
    $totalBilledToday = $row['total_billed'] ?? 0.00;
    $totalSalesToday = $row['total_sales'] ?? 0;
}
$stmt->close();

// Get the count of low stock items
$lowStockQuery = "SELECT COUNT(*) AS low_stock_count 
                  FROM products 
                  WHERE quantity_in_stock <= low_stock_threshold";
$lowStockResult = $conn->query($lowStockQuery);
if ($lowStockResult && $row = $lowStockResult->fetch_assoc()) {
    $lowStockCount = $row['low_stock_count'];
}



// Get the total number of employees
$employeeQuery = "SELECT COUNT(*) AS employee_count FROM employees";
$employeeResult = $conn->query($employeeQuery);
if ($employeeResult && $row = $employeeResult->fetch_assoc()) {
    $employeeCount = $row['employee_count'];
}

$currentDateTime = date('Y-m-d H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="container">
        
        <div class="top">
            <div><img class="logo" src="../fruitcart-logo.png" alt="logo"></div>
            <div class="prd-dash"><h1>Admin Dashboard</h1></div>
            <div>
                <button class="back" onclick="window.location.href='owner_dashboard.php'">Back</button>
            </div>
        </div>

        <div class="quickstat">
            <h2 class="quick-head">Quick Status</h2>
            <div class="notice">
                <div class="stat">
                    <p>Total Amount Billed Today: <span id="total-billed">₹<?php echo number_format($totalBilledToday, 2); ?></span></p>
                </div>
                <div class="stat">
                    <p>Total Number of Sales Today: <span id="total-sales"><?php echo $totalSalesToday; ?></span></p>
                </div>
                <div class="stat">
                    <p>Number of Low Stock Items: <span id="low-stock-count"><?php echo $lowStockCount; ?></span></p>
                </div>
                <div class="stat">
                    <p>Number of Employees: <span id="employee-count"><?php echo $employeeCount; ?></span></p>
                </div>
            </div>
        </div>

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


        <div class="Employee-sales">
            <h2>Employee-wise Sales</h2>
            <?php 
            
                // Fetch employee-wise sales data
                $query = "SELECT 
                                e.employee_id, 
                                e.name, 
                                COUNT(s.sale_id) AS total_sales, 
                                SUM(s.total_amount) AS total_amount
                            FROM 
                                employees e
                            LEFT JOIN 
                                sales s ON e.employee_id = s.employee_id
                            WHERE 
                                DATE(s.sale_date) = CURRENT_DATE() 
                            GROUP BY 
                                e.employee_id
                            ORDER BY 
                                total_amount DESC;";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0): ?>
                <table class="employee-sales-table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Total Sales</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['employee_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['total_sales']); ?></td>
                                <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-employee-sales">No sales data available.</p>
            <?php endif; ?>
        </div>

        <div class="Product-sales">
            <h2>Top 5 Products by Sales Quantity</h2>
            <?php 

                // Fetch top 5 products based on quantity sold
                $query = "
                SELECT 
                    p.product_id, 
                    p.product_name, 
                    SUM(sd.quantity) AS total_quantity_sold 
                FROM 
                    sales_details sd
                INNER JOIN 
                    products p ON sd.product_id = p.product_id
                GROUP BY 
                    p.product_id, p.product_name
                ORDER BY 
                    total_quantity_sold DESC
                LIMIT 5";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0): ?>
                    <table class="product-sales-table">
                        <thead>
                            <tr>
                                <th>Product ID</th>
                                <th>Product Name</th>
                                <th>Total Quantity Sold</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['total_quantity_sold']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-product-sales">No sales data available.</p>
                <?php endif; ?>
            </div>



    </div>
</body>
</html>
