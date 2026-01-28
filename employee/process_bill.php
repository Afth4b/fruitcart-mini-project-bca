<?php
session_start();
include("../connection.php");

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../login/shop-login.php");
    exit;
}

$billData = [];
$totalAmount = 0;
$customerDetails = [];

// Check if the sale ID is available (after inserting the sale)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['customer_id'])) {
        $customerId = $_POST['customer_id'];

        // Fetch customer cart details for the given customer ID
        $fetchCartQuery = "SELECT c.product_id, c.product_name, c.quantity, c.total_price, cu.name, cu.mobile_number 
                           FROM customer_cart AS c
                           JOIN customers AS cu ON c.customer_id = cu.customer_id
                           WHERE c.customer_id = ? AND c.status = 'Pending'";
        $stmt = $conn->prepare($fetchCartQuery);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            header("Location: pending-bills.php?error=No pending items for this customer.");
            exit;
        }

        // Fetch customer details
$query = "SELECT name, mobile_number FROM customers WHERE customer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$stmt->bind_result($customerName, $mobileNumber);
$stmt->fetch();
$stmt->close();

// Initialize variables
$totalAmount = 0;
$billData = [];

// Fetch the cart details and calculate the total amount
$query = "SELECT c.product_id, c.product_name, c.quantity, c.total_price 
          FROM customer_cart AS c
          WHERE c.customer_id = ? AND c.status = 'Pending'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$result = $stmt->get_result();

// Process the cart details and store them in billData
while ($row = $result->fetch_assoc()) {
    $billData[] = [
        'product_id' => $row['product_id'],
        'quantity' => $row['quantity'],
        'total_price' => $row['total_price'],
        'product_name' => $row['product_name'],
        'customer_name' => $customerName,
        'mobile_number' => $mobileNumber
    ];
    $totalAmount += $row['total_price'];
}
$stmt->close();

// Insert into the sales table
$employeeId = $_SESSION['employee_id'];
$insertSaleQuery = "INSERT INTO sales (customer_name, mobile_number, total_amount, employee_id) 
                    VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($insertSaleQuery);
$stmt->bind_param("ssdi", $customerName, $mobileNumber, $totalAmount, $employeeId);
$stmt->execute();
$saleId = $conn->insert_id; // Get the generated sale ID
$stmt->close();


        // Process each product in the customer's cart
        foreach ($billData as $item) {
            $productId = $item['product_id'];
            $quantity = $item['quantity'];
            $totalPrice = $item['total_price'];

            // Insert product details into sales_details table
            $insertSaleDetailsQuery = "INSERT INTO sales_details (sale_id, product_id, quantity, total_price) 
                                       VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insertSaleDetailsQuery);
            $stmt->bind_param("iiid", $saleId, $productId, $quantity, $totalPrice);
            $stmt->execute();

            // Update the product stock
            $updateStockQuery = "UPDATE products SET quantity_in_stock = quantity_in_stock - ? WHERE product_id = ?";
            $updateStmt = $conn->prepare($updateStockQuery);
            $updateStmt->bind_param("ii", $quantity, $productId);
            $updateStmt->execute();
        }

        // Mark cart items as "Billed"
        $updateCartQuery = "UPDATE customer_cart SET status = 'Submitted' WHERE customer_id = ?";
        $stmt = $conn->prepare($updateCartQuery);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
    } else {
        echo "<script>alert('Error Occured');</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bill.css">
    <title>Bill Receipt</title>
</head>
<body>
<div style="text-align: right; margin-top: 10px; margin-right: 20px;">
<a href="employee_dashboard.php" style="background-color: #4CAF50; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold;">Back</a>

    </div>
    <div id="printid">
        <h1 style="text-align: center;">Fruit Cart Billing System</h1>
        <h2 style="text-align: center;">Bill Receipt</h2>
        <div style="margin-bottom: 20px;">
            <strong>Customer Name:</strong> <?php echo $billData[0]['customer_name']; ?><br>
            <strong>Mobile Number:</strong> <?php echo $billData[0]['mobile_number']; ?><br>
            <strong>Employee Name:</strong> <?php echo $_SESSION['username']; ?><br>
        </div>
        <table border="1" style="width:100%; border-collapse: collapse; text-align: center;">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price per Kg</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Display each product in the bill
            foreach ($billData as $item) {
                // Fetch product price for each product_id
                $productId = $item['product_id'];
                $query = "SELECT price_per_kg FROM products WHERE product_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $productId);
                $stmt->execute();
                $stmt->bind_result($pricePerKg);
                $stmt->fetch();
                $stmt->close();
                ?>
                <tr>
                    <td><?php echo $item['product_id']; ?></td>
                    <td><?php echo $item['product_name']; ?></td>
                    <td>₹<?php echo $pricePerKg; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>₹<?php echo $item['total_price']; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <h3 style="text-align: right; margin-top: 20px;">Total Amount: ₹<?php echo $totalAmount; ?></h3>
    </div>
    <button onclick="printDiv('printid')" style="margin-top: 20px;">Print Bill</button>
</body>
<script>
    function printDiv(divId) {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF();

        html2canvas(document.getElementById(divId), { scale: 2 }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const imgWidth = 190;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            pdf.addImage(imgData, 'PNG', 10, 10, imgWidth, imgHeight);
            pdf.save("GeneratedBill.pdf");
        });
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</html>
