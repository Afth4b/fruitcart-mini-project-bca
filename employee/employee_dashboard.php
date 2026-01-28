<?php
session_start();
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['employee_id'])) {
    header("Location: shop-login.php");
    exit();
}


// Fetch employee_id from session
$employeeId = $_SESSION['employee_id'];

// Quick stat section 
$totalBilledToday = 0.00;
$totalSalesToday = 0;
$lowStockCount = 0;
$pendingCount = 0;

// Get today's date
$today = date('Y-m-d');

// Calculate the total amount billed today and number of sales by this employee
$billedQuery = "SELECT SUM(total_amount) AS total_billed, COUNT(*) AS total_sales 
                FROM sales 
                WHERE sale_date = ? AND employee_id = ?";
$stmt = $conn->prepare($billedQuery);
$stmt->bind_param("si", $today, $employeeId);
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

// Get the count of pending bills
$pendingQuery = "SELECT COUNT(DISTINCT customer_id) AS pending_count 
                 FROM customer_cart 
                 WHERE status = 'Pending'";
$pendingResult = $conn->query($pendingQuery);
if ($pendingResult && $row = $pendingResult->fetch_assoc()) {
    $pendingCount = $row['pending_count'];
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
                <button class="logout" onclick="window.location.href='../logout.php'">Logout</button>
            </div>
        </header>
    </div>

    <div class="content">

    <div class="quickstat">
    <h2 class="quick-head">Quick Status</h2>
    <div class="notice">
        <div class="stat">
            <p>Total Amount Billed Today: <span id="total-billed">₹<?php echo number_format($totalBilledToday, 2); ?></span></p>
        </div>
        <div class="stat">
            <p>Total Number of Sales Today: <span id="total-sales"><?php echo $totalSalesToday; ?></span></p><br>
            <button class="pending-btn" onclick="window.location.href='emp-sales.php'">View</button>
        </div>
        <div class="stat">
            <p>Number of Low Stock Items: <span id="low-stock-count"><?php echo $lowStockCount; ?></span></p><br>
            <button class="pending-btn" onclick="window.location.href='Low-stock.php'">View</button>
        </div>
        <div class="stat">
            <p>Pending Bills: <span id="pending-bills"><?php echo $pendingCount; ?></span></p><br><br>
            <button class="pending-btn" onclick="window.location.href='pending-bills.php'">View</button>
        </div>
    </div>
</div>


        <div class="search-div">
            <input type="text" id="search-input" placeholder="Search product" class="search-input">
            <button class="bill-btn" onclick="generateBill()">Generate Bill</button>
        </div>

        <div class="product-grid" id="product-grid">
            <!-- Products will be dynamically loaded here -->
        </div>
    </div>
    

    <!-- JavaScript for handling AJAX search and billing -->
    <script>
        let billItems = [];

        function listProducts() {
            const searchValue = this.value || " ";

            // Create an AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'search_products.php?search=' + searchValue, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Update the product grid with the search results
                    document.getElementById('product-grid').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        listProducts();
        document.getElementById('search-input').addEventListener('input', listProducts);

        // Add product to bill array
        function addToBill(productId, productName, pricePerKg) {
            const quantity = document.getElementById('quantity-' + productId).value;
            if (quantity <= 0) {
                alert('Please enter a valid quantity');
                return;
            }

            const totalPrice = (pricePerKg * quantity).toFixed(2);

            // Add item to the bill array
            billItems.push({
                product_id: productId,
                name: productName,
                price_per_kg: pricePerKg,
                quantity: quantity,
                total_price: totalPrice
            });

            alert('Product ' + productName + ' added to bill with quantity: ' + quantity);
        }

        // Function to generate the bill and redirect to the bill page
        function generateBill() {
    if (billItems.length === 0) {
        alert('No items in the bill.');
        return;
    }

    // Capture customer details
    const customerName = prompt("Enter Customer Name:");
    const mobileNumber = prompt("Enter Mobile Number:");

    if (!customerName || !mobileNumber || !saleType) {
        alert("All customer details are required.");
        return;
    }

    // Send the bill data and customer details to the server via POST
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'bill.php';

    // Add bill data
    const billData = document.createElement('input');
    billData.type = 'hidden';
    billData.name = 'bill_data';
    billData.value = JSON.stringify(billItems);
    form.appendChild(billData);

    // Add customer data
    form.appendChild(createHiddenInput('customer_name', customerName));
    form.appendChild(createHiddenInput('mobile_number', mobileNumber));
    form.appendChild(createHiddenInput('sale_type', saleType));

    document.body.appendChild(form);
    form.submit();
}

function createHiddenInput(name, value) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = value;
    return input;
}

    </script>

</body>
</html>