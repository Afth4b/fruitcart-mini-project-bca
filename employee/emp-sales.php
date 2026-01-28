<?php
session_start();
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['employee_id'])) {
    header("Location: shop-login.php");
    exit();
}

// Get the current date and employee ID from session
$currentDate = date('Y-m-d');
$employee_id = $_SESSION['employee_id'];

// Fetch sales made by the employee on the current day
$query = "
    SELECT 
        s.sale_id,
        s.customer_name,
        s.mobile_number,
        SUM(s.total_amount) AS total_amount
    FROM 
        sales s
    WHERE 
        DATE(s.sale_date) = ? AND s.employee_id = ?
";

$stmt = $conn->prepare($query);
if ($stmt) {
    $stmt->bind_param("si", $currentDate, $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    die("Query preparation failed: " . $conn->error);
}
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
            <div class="own-dash"><h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1></div>
            <p>Date: <?php echo date('Y-m-d H:i:s'); ?></p>
            <div>
                <button class="logout" onclick="window.location.href='employee_dashboard.php'">Back</button>
            </div>
        </header>

        <div class="content">
            <h2 style="text-align: center; margin-top: 20px;margin-bottom : 10px;  font-size: 30px; color: #228b22;">Today Sales</h2>
            <?php if ($result && $result->num_rows > 0): ?>
                <table style="margin:auto; width: 75%; border-collapse: collapse; ; font-size: 18px; text-align: left; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
    <thead>
        <tr style="background-color: #4CAF50; color: white; border-bottom: 2px solid #ddd;">
            <th style="padding: 10px; border: 1px solid #ddd;">Sale ID</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Customer Name</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Mobile Number</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Total Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #ddd; background-color: <?php echo ($row['sale_id'] % 2 == 0) ? '#f9f9f9' : '#fff'; ?>;">
                <td style="padding: 10px; border: 1px solid #ddd;"><?php echo ($row['sale_id']); ?></td>
                <td style="padding: 10px; border: 1px solid #ddd;"><?php echo ($row['customer_name']); ?></td>
                <td style="padding: 10px; border: 1px solid #ddd;"><?php echo ($row['mobile_number']); ?></td>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold; color: #4CAF50;"><?php echo ($row['total_amount']); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

            <?php else: ?>
                <p>No sales recorded for today.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
