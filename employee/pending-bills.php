<?php

session_start();
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['employee_id'])) {
    header("Location: shop-login.php");
    exit();
}

// Fetch pending bills with customer details
$sql = "SELECT c.customer_id, cu.name, cu.mobile_number, 
               GROUP_CONCAT(c.product_id) AS product_ids, 
               GROUP_CONCAT(c.product_name) AS product_names, 
               GROUP_CONCAT(c.quantity) AS quantities, 
               GROUP_CONCAT(c.total_price) AS total_prices 
        FROM customer_cart AS c
        JOIN customers AS cu ON c.customer_id = cu.customer_id
        WHERE c.status = 'Pending'
        GROUP BY c.customer_id";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pending-bills.css">
    <title>Pending Bills</title>
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <h1>Pending Bills</h1>
            <button class="back-btn" onclick="window.location.href='employee_dashboard.php'">Back to Dashboard</button>
        </header>

        <div class="bills-list">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="pending-customer">
                        <h3>Customer: <?php echo $row['name']; ?></h3>
                        <p>Mobile: <?php echo $row['mobile_number']; ?></p>
                        <button onclick="generatePendingBill('<?php echo $row['customer_id']; ?>')">Generate Bill</button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No pending bills at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function generatePendingBill(customerId) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'process_bill.php';

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'customer_id';
            input.value = customerId;
            form.appendChild(input);

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
